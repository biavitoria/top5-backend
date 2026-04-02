<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Musica extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'youtube_url',
        'aprovado',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
