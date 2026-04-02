<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Models\Musica;

class MusicaController extends Controller
{
    private $youtubeApiKey;

    public function __construct()
    {
        $this->youtubeApiKey = env('YOUTUBE_API_KEY');
    }

    // LISTAR TODAS
    public function index()
    {
        return Musica::all();
    }

    // ENVIAR SUGESTÃO
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'youtube_url' => ['required', 'url', 'regex:/^(https?\:\/\/)?(www\.youtube\.com|youtu\.?be)\/.+$/']
        ], [
            'youtube_url.regex' => 'Apenas links do YouTube são permitidos',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $url = strip_tags($request->youtube_url);
        $videoId = $this->extrairVideoId($url);

        if (!$videoId) {
            return response()->json(['error' => 'Link do YouTube inválido'], 422);
        }

        $response = Http::get("https://www.googleapis.com/youtube/v3/videos", [
            'id' => $videoId,
            'part' => 'snippet,statistics',
            'key' => $this->youtubeApiKey,
        ]);

        if (!$response->ok() || empty($response['items'])) {
            return response()->json(['error' => 'Não foi possível acessar o YouTube'], 422);
        }

        $video = $response['items'][0];

        $musica = Musica::create([
            'titulo' => $video['snippet']['title'],
            'youtube_url' => $url,
            'views' => $video['statistics']['viewCount'],
            'aprovado' => auth()->user()->is_admin ? true : false,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Música enviada com sucesso!',
            'musica' => $musica
        ], 201);
    }

    private function extrairVideoId($url)
    {
        if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $matches)) {
            return $matches[1];
        }
        if (preg_match('/v=([^\?&]+)/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }

    // TOP 5
    public function top5()
    {
        return Musica::where('aprovado', true)
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    }

    // OUTRAS
    public function outras()
    {
        return Musica::where('aprovado', true)
            ->orderBy('views', 'desc')
            ->paginate(5, ['*'], 'page', request()->page + 1);
    }

    // PENDENTES
    public function pendentes()
    {
        return Musica::where('aprovado', false)
            ->with('user') // 🔥 pra aparecer o nome no React
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // APROVAR
    public function aprovar($id)
    {
        $musica = Musica::findOrFail($id);
        $musica->aprovado = true;
        $musica->save();

        return response()->json(['message' => 'Música aprovada']);
    }

    // REPROVAR (DELETE)
    public function destroy($id)
    {
        $musica = Musica::findOrFail($id);
        $musica->delete();

        return response()->json(['message' => 'Música removida']);
    }

    public function update(Request $request, $id)
    {
        $musica = Musica::findOrFail($id);

        $musica->update([
            'titulo' => $request->titulo ?? $musica->titulo,
            'youtube_url' => $request->youtube_url ?? $musica->youtube_url,
        ]);

        return response()->json(['message' => 'Atualizado com sucesso']);
    }
}