<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Musica;

class MusicaSeeder extends Seeder
{
    public function run(): void
    {
        $musicas = [
            [
                'titulo' => 'O Mineiro e o Italiano',
                'youtube_url' => 'https://www.youtube.com/watch?v=s9kVG2ZaTS4',
                'views' => 5200000,
                'aprovado' => true,
                'user_id' => 1
            ],
            [
                'titulo' => 'Pagode em Brasília',
                'youtube_url' => 'https://www.youtube.com/watch?v=lpGGNA6_920',
                'views' => 5000000,
                'aprovado' => true,
                'user_id' => 1
            ],
            [
                'titulo' => 'Rio de Lágrimas',
                'youtube_url' => 'https://www.youtube.com/watch?v=FxXXvPL3JIg',
                'views' => 153000,
                'aprovado' => true,
                'user_id' => 1
            ],
            [
                'titulo' => 'Tristeza do Jeca',
                'youtube_url' => 'https://www.youtube.com/watch?v=tRQ2PWlCcZk',
                'views' => 154000,
                'aprovado' => true,
                'user_id' => 1
            ],
            [
                'titulo' => 'Terra Roxa',
                'youtube_url' => 'https://www.youtube.com/watch?v=4Nb89GFu2g4',
                'views' => 3300000,
                'aprovado' => true,
                'user_id' => 1
            ],
        ];

        foreach ($musicas as $musica) {
            Musica::create($musica);
        }
    }
}