<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameUpdate extends Model
{
    protected $table = 'update_tbl';
    protected $primaryKey = 'id_update';

    public $timestamps = false;

    protected $fillable = [
        'judul_update',
        'deskripsi_update',
        'tanggal_update',
        'id_game'
    ];

    public function game()
    {
        return $this->belongsTo(Game::class, 'id_game', 'id_game');
    }
}