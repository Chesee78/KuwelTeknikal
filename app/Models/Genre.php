<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genre';
    protected $primaryKey = 'id_genre';

    public $timestamps = false;

    protected $fillable = [
        'nama_genre',
        'keterangan'
    ];

    public function games()
    {
        return $this->hasMany(Game::class, 'id_genre', 'id_genre');
    }
}