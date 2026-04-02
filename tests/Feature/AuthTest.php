<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'password' => bcrypt('123456')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => '123456'
        ]);

        $response->assertStatus(200);
    }

    public function test_user_can_create_music()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/musicas', [
            'youtube_url' => 'https://www.youtube.com/watch?v=s9kVG2ZaTS4'
        ]);

        $response->assertStatus(201);
    }
}
