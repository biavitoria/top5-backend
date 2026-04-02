<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class MusicaFactory extends Factory
{
    protected $model = \App\Models\Musica::class;

    public function definition()
    {
        return [
            'titulo' => $this->faker->sentence(),
            'youtube_url' => 'https://www.youtube.com/watch?v=' . $this->faker->regexify('[A-Za-z0-9]{11}'),
            'aprovado' => false,
            'user_id' => User::factory(), // ⚡ cria automaticamente um usuário
        ];
    }
}