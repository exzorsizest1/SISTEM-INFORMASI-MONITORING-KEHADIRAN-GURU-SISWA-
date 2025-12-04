<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $absensi = Absensi::with('user')->latest()->get();

        return view('admin.laporan-kehadiran', compact('absensi'));
    }

    public function export($jenis)
    {
        // Hanya biarkan admin yang bisa mengakses export
        if (auth()->user()->peran->name !== 'admin') {
            abort(403, 'Tidak punya akses');
        }

        $absensi = Absensi::with('user')->get();

        if ($jenis == 'excel') {
            return Excel::download(new \App\Exports\AbsensiExport, 'laporan-kehadiran.xlsx');
        }

        if ($jenis == 'pdf') {
            $pdf = Pdf::loadView('admin.export.pdf', compact('absensi'));
            return $pdf->download('laporan-kehadiran.pdf');
        }

        return back();
    }

}
