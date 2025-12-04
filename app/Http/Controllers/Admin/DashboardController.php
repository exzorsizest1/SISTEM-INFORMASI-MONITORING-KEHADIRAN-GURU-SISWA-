<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Materi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGuru   = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'guru'))->count();
        $totalSiswa  = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'siswa'))->count();
        $tugasAktif  = Tugas::count();
        $totalMateri = Materi::count();

        return view('admin.dashboard', compact(
            'totalGuru',
            'totalSiswa',
            'tugasAktif',
            'totalMateri'
        ));
    }
}
