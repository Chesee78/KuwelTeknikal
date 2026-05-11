<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'game';
    protected $primaryKey = 'id_game';

    public $timestamps = false;

    protected $fillable = [
        'judul_game',
        'deskripsi_game',
        'tanggal',
        'gambar',
        'id_genre',
        'id_user'
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class, 'id_genre', 'id_genre');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}