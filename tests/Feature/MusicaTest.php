<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MusicaTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_usuario_pode_enviar_musica()
    {
        $user = \App\Models\User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/musicas', [
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
        ]);

        $response->assertStatus(201);
    }

    public function test_admin_pode_aprovar()
    {
        $admin = \App\Models\User::factory()->create([
            'is_admin' => true
        ]);

        $musica = \App\Models\Musica::factory()->create([
            'aprovado' => false
        ]);

        $response = $this->actingAs($admin)->put("/api/musicas/{$musica->id}/aprovar");

        $response->assertStatus(200);
    }
}