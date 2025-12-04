<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'judul_materi',
        'deskripsi',
        'link_file',
        'mapel',
    ];

    /**
     * Definisi relasi: Materi diunggah oleh satu User (Uploader).
     * Relasi one-to-many terbalik (belongsTo).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function uploader()
    {
        // Memastikan model User diimpor dan relasi dikembalikan (return)
        return $this->belongsTo(User::class, 'user_id');
    }
}