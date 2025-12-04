<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // Izinkan kolom ini diisi
    protected $fillable = ['user_id', 'status', 'tanggal', 'waktu'];

    // Relasi ke User (Setiap absen milik satu siswa)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}