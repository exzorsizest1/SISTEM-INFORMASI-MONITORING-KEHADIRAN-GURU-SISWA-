<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Absensi; // Panggil Model Absensi
use App\Models\Tugas; // Panggil Model Tugas (Untuk CRUD)
use App\Models\Materi; // Panggil Model Materi (Untuk Siswa & CRUD Guru)
use Carbon\Carbon; // Panggil Pengatur Waktu
use App\Http\Controllers\SubmissionController; // Panggil Submission Controller
use App\Http\Controllers\DashboardGuruController; 

// Hapus import MateriController (karena menggunakan Closure)

/*
|--------------------------------------------------------------------------
| Web Routes - E-Learning Tadulako
|--------------------------------------------------------------------------
*/

// 1. RUTE UTAMA: Menampilkan halaman PILIH PERAN (home page)
Route::get('/', function () {
    return view('pilih-peran');
})->name('home');

// ==========================================
// A. LOGIN SYSTEM & LOGOUT UMUM
// ==========================================

// 3. LOGOUT (Diarahkan kembali ke halaman pemilihan peran)
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    $request->session()->forget('QR_ACTIVE'); 
    return redirect()->route('home');
})->name('logout');


// ==========================================
// B. KHUSUS LOGIN SISWA & PROTEKSI SISWA (Views di root)
// ==========================================

// 1. TAMPILKAN FORM LOGIN SISWA
Route::get('/login/siswa', function () {
    return view('login');
})->name('login')->middleware('guest'); 

// 2. PROSES LOGIN SISWA
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $isSiswa = User::where('id', $user->id)->whereHas('peran', fn($q) => $q->where('nama_peran', 'siswa'))->exists();
        
        if (!$isSiswa) {
            Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); 
            return back()->withErrors(['email' => 'Akses Ditolak! Gunakan login yang sesuai peran Anda.']);
        }
        
        $request->session()->regenerate();
        return redirect()->route('dashboard'); 
    }
    return back()->withErrors(['email' => 'Email atau password yang Anda masukkan salah.'])->onlyInput('email');
})->name('login.proses');


// B-1. AREA PROTEKSI SISWA
Route::middleware(['auth', 'role:siswa'])->group(function () {
     Route::get('/laporan/kehadiran/export/{jenis}', [LaporanController::class, 'export'])->name('laporan.kehadiran.export');
    
    // 1. DASHBOARD SISWA
    Route::get('/dashboard-siswa', function () {
        $user = Auth::user();
        $totalHadir = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
        // BARIS DI BAWAH SUDAH DIKOREKSI (NBSP dihapus)
        $totalIzin = Absensi::where('user_id', $user->id)->where('status', 'izin')->count();
        $totalAlpha = Absensi::where('user_id', $user->id)->where('status', 'alpha')->count();
        return view('dashboard', compact('totalHadir', 'totalIzin', 'totalAlpha'));
    })->name('dashboard');

    // 2. HALAMAN MATERI PELAJARAN
    Route::get('/materi-siswa', function () {
        $materials = Materi::with('uploader')->latest()->get(); 
        
        return view('materi', compact('materials')); 
    })->name('materi'); 

    // 3. HALAMAN RIWAYAT ABSENSI
    Route::get('/absensi-siswa', function () {
        $user = Auth::user();
        $riwayat = Absensi::where('user_id', $user->id)->orderBy('tanggal', 'desc')->orderBy('waktu', 'desc')->get();
        // BARIS DI BAWAH SUDAH DIKOREKSI (NBSP dihapus)
        $totalHadir = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
        $totalIzin = Absensi::where('user_id', $user->id)->where('status', 'izin')->count();
        $totalAlpha = Absensi::where('user_id', $user->id)->where('status', 'alpha')->count();
        return view('absensi', compact('riwayat', 'totalHadir', 'totalIzin', 'totalAlpha'));
    })->name('absensi');


    // 4. PROSES SCAN QR CODE
    Route::post('/absen/scan', function (Request $request) {
        $isiQR = $request->input('qr_code');
        $user = Auth::user();
        $hariIni = Carbon::now()->toDateString(); 
        
        $qrSession = session('QR_ACTIVE', []); 

        if (empty($qrSession) || !($qrSession['status'] ?? false)) {
             return response()->json(['status' => 'error', 'message' => 'Sesi absensi belum diaktifkan atau sudah diakhiri Guru.']);
        }

        $expiryTimestamp = $qrSession['expires_at'];
        
        if (Carbon::now()->timestamp > $expiryTimestamp) {
            $request->session()->forget('QR_ACTIVE');
            return response()->json(['status' => 'error', 'message' => 'Waktu absensi sudah HABIS. Sesi berakhir.']);
        }

        $expectedDatePrefix = 'PRESENSI_' . $hariIni; 
        $sudahAbsen = Absensi::where('user_id', $user->id)->where('tanggal', $hariIni)->exists();

        if ($sudahAbsen) {
            return response()->json(['status' => 'error', 'message' => 'Anda sudah absen hari ini!']);
        }

        if (strpos($isiQR, $expectedDatePrefix) === 0) { 
            Absensi::create(['user_id' => $user->id, 'status' => 'hadir', 'tanggal' => $hariIni, 'waktu' => Carbon::now()->toTimeString()]);
            return response()->json(['status' => 'success', 'message' => 'Absensi Berhasil!']);
        } 
        else {
            return response()->json(['status' => 'error', 'message' => 'QR Code Salah!']);
        }

    })->name('absen.scan');

});


// ==========================================
// C. KHUSUS LOGIN GURU & PROTEKSI GURU
// ==========================================

Route::get('/login/guru', function () {
    return view('login-guru');
})->name('login.guru')->middleware('guest');

Route::post('/login/guru', function (Request $request) {
    $credentials = $request->validate([ 'email' => 'required|email', 'password' => 'required' ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $isGuru = User::where('id', $user->id)->whereHas('peran', fn($q) => $q->where('nama_peran', 'guru'))->exists();

        if (!$isGuru) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return back()->withErrors(['email' => 'Akses Ditolak! Anda bukan Guru.']); }
        
        $request->session()->regenerate();
        return redirect()->route('dashboard.guru'); 
        
    }
    return back()->withErrors(['email' => 'Email/Password Salah'])->onlyInput('email');
})->name('login.guru.proses');


// C-1. AREA PROTEKSI GURU
Route::middleware(['auth', 'role:guru'])->group(function () {
    
    // 1. DASHBOARD GURU
    Route::get('/dashboard-guru', [DashboardGuruController::class, 'index'])->name('dashboard.guru');

    // 2. HALAMAN TUGAS & NILAI (INDEX)
    Route::get('/guru/tugas', [SubmissionController::class, 'indexTugas'])->name('tugas.index');
    
    // 3. GENERATE & TAMPILKAN QR CODE
    Route::get('/guru/absen-qr', function (Request $request) {
        $user = Auth::user();
        
        $qrSession = session('QR_ACTIVE', []); 
        
        if (is_array($qrSession) && ($qrSession['status'] ?? false) && (Carbon::now()->timestamp < ($qrSession['expires_at'] ?? 0))) {
             $expiryTime = Carbon::createFromTimestamp($qrSession['expires_at']);
        } else {
             $expiryTime = Carbon::now()->addMinutes(10);
             $request->session()->put('QR_ACTIVE', [
                 'status' => true,
                 'expires_at' => $expiryTime->timestamp
             ]); 
        }

        $qrData = 'PRESENSI_' . Carbon::now()->toDateString() . '_GURU' . $user->id . '_EXP' . $expiryTime->timestamp;
        $expiryMillis = $expiryTime->timestamp * 1000;

        return view('guru.qr-show', compact('qrData', 'expiryTime', 'expiryMillis'));
    })->name('qr.show');
    
    // 4. AKHIRI SESI ABSENSI (POST)
    Route::post('/guru/absen-qr/end', function (Request $request) {
        $request->session()->forget('QR_ACTIVE'); 
        
        return redirect()->route('dashboard.guru')
                         ->with('success', 'Sesi Absensi Mata Pelajaran berhasil diakhiri.');
    })->name('qr.end');

    // 5. LOGIC PENYIMPANAN TUGAS BARU (POST) - (Rute ini dipanggil oleh modal tambah tugas)
    Route::post('/guru/tugas/store', function (Request $request) { 
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'mapel' => 'required|string',
            'deadline' => 'required|date',
        ]);
        
        Tugas::create([
            'user_id' => Auth::id(), 
            'judul' => $validated['judul'],
            'mapel' => $validated['mapel'],
            'deadline' => $validated['deadline'],
            'status_penilaian' => 'Belum Dinilai' // Default status saat tugas baru dibuat
        ]);
        
        return redirect()->route('dashboard.guru')
                         ->with('success', '✅ Tugas "' . $validated['judul'] . '" berhasil ditambahkan ke database dan siap dinilai!');
    })->name('tugas.store');

    Route::get('/laporan/kehadiran', function () {

    // Ambil data absensi + relasi user
    $absensi = Absensi::with('user')
        ->orderBy('tanggal', 'desc')
        ->orderBy('waktu', 'desc')
        ->get();

    // Statistik
    $totalHadir = Absensi::where('status', 'hadir')->count();
    $totalIzin  = Absensi::where('status', 'izin')->count();
    $totalAlpha = Absensi::where('status', 'alpha')->count();

    return view('admin.laporan', compact('absensi', 'totalHadir', 'totalIzin', 'totalAlpha'));

})->name('laporan.kehadiran');


// 5b. EXPORT DATA (Excel / PDF)
Route::get('/laporan/kehadiran/export/{format}', function ($format) {

    if ($format === 'excel') {
        return back()->with('success', '✔ Export Excel berhasil! (Simulasi — install Laravel Excel untuk fitur nyata)');
    }

    if ($format === 'pdf') {
        return back()->with('success', '✔ Export PDF berhasil! (Simulasi — install DomPDF untuk fitur nyata)');
    }

    return back()->with('error', 'Format tidak valid!');

})->name('laporan.kehadiran.export');

    // 6. RUTE POST UNTUK MENYIMPAN NILAI BARU (AJAX)
    Route::post('/submissions/grade', [SubmissionController::class, 'storeGrade'])->name('submissions.grade.store');
    
    // ==========================================
    // 7. KELOLA MATERI PEMBELAJARAN (CRUD CLOSURE)
    // ==========================================

    // 7a. INDEX - Tampilkan Daftar Materi
    Route::get('/guru/materi', function () {
        $materi = Materi::with('uploader')->latest()->get();
        return view('guru.materi.index', compact('materi'));
    })->name('guru.materi.index');
    
    // 7b. CREATE - Form Tambah Materi
    Route::get('/guru/materi/create', function () {
        return view('guru.materi.create');
    })->name('guru.materi.create');

    // 7c. STORE - Simpan Materi Baru
    Route::post('/guru/materi', function (Request $request) {
        $validated = $request->validate([
            'judul_materi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            // Asumsi: Jika ada upload file, ini harus diubah, tapi untuk saat ini menggunakan link.
            'link_file' => 'nullable|url', 
            'mapel' => 'required|string',
        ]);

        Materi::create([
            'user_id' => Auth::id(),
            'judul_materi' => $validated['judul_materi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'link_file' => $validated['link_file'] ?? null,
            'mapel' => $validated['mapel'],
        ]);

        return redirect()->route('guru.materi.index')->with('success', '✅ Materi baru berhasil ditambahkan!');
    })->name('guru.materi.store');

    // 7d. SHOW - Tampilkan Detail Materi (Route Model Binding)
    Route::get('/guru/materi/{materi}', function (Materi $materi) {
        return view('guru.materi.show', compact('materi'));
    })->name('guru.materi.show');

    // 7e. EDIT - Form Edit Materi (Route Model Binding)
    Route::get('/guru/materi/{materi}/edit', function (Materi $materi) {
        return view('guru.materi.edit', compact('materi'));
    })->name('guru.materi.edit');

    // 7f. UPDATE - Proses Update Materi (Route Model Binding)
    Route::put('/guru/materi/{materi}', function (Request $request, Materi $materi) {
        $validated = $request->validate([
            'judul_materi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'link_file' => 'nullable|url',
            'mapel' => 'required|string',
        ]);

        $materi->update([
            'judul_materi' => $validated['judul_materi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'link_file' => $validated['link_file'] ?? null,
            'mapel' => $validated['mapel'],
        ]);

        return redirect()->route('guru.materi.index')->with('success', '✅ Materi "' . $materi->judul_materi . '" berhasil diperbarui!');
    })->name('guru.materi.update');

    // 7g. DESTROY - Hapus Materi (Route Model Binding)
    Route::delete('/guru/materi/{materi}', function (Materi $materi) {
        $judulMateri = $materi->judul_materi;
        $materi->delete();
        return redirect()->route('guru.materi.index')->with('success', '✅ Materi "' . $judulMateri . '" berhasil dihapus!');
    })->name('guru.materi.destroy');

});


// ==========================================
// D. KHUSUS LOGIN ADMINISTRATOR & PROTEKSI ADMIN (Views di root)
// ==========================================
// ... (Rute Admin tetap sama) ...
Route::get('/login/admin', function () {
    return view('login-admin');
})->name('login.admin')->middleware('guest');

Route::post('/login/admin', function (Request $request) {
    $credentials = $request->validate([ 'email' => 'required|email', 'password' => 'required' ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $isAdmin = User::where('id', $user->id)->whereHas('peran', fn($q) => $q->where('nama_peran', 'admin'))->exists();

        if (!$isAdmin) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return back()->withErrors(['email' => 'Bukan Administrator!']); }
        
        $request->session()->regenerate();
        return redirect()->route('dashboard.admin');
        
    }
    return back()->withErrors(['email' => 'Kredensial tidak valid.'])->onlyInput('email');
})->name('login.admin.proses');


// ==========================================
// D-1. AREA PROTEKSI ADMINISTRATOR (UPDATE LENGKAP)
// ==========================================
Route::middleware(['auth', 'role:admin'])->group(function () {
     Route::get('/laporan-kehadiran', [LaporanController::class, 'index'])->name('laporan.kehadiran');
    Route::get('/laporan-kehadiran/export/{jenis}', [LaporanController::class, 'export'])->name('laporan.kehadiran.export');

    // 1. DASHBOARD ADMIN
    Route::get('/dashboard-admin', function () {
        $user = Auth::user();
        
        // Hitung statistik real-time
        $totalGuru = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'guru'))->count();
        $totalSiswa = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'siswa'))->count();
        $tugasAktif = Tugas::where('status_penilaian', 'Belum Dinilai')->count();
        
        try {
            $totalMateri = Materi::count();
        } catch (\Exception $e) {
            $totalMateri = 0;
        }
        
        return view('dashboard-admin', compact('user', 'totalGuru', 'totalSiswa', 'tugasAktif', 'totalMateri'));
    })->name('dashboard.admin');
    
    
    // ==========================================
    // 2. KELOLA GURU
    // ==========================================
    
    // 2a. INDEX - Tampilkan Daftar Guru
    Route::get('/admin/guru', function () {
        $guru = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'guru'))
                     ->with('peran')
                     ->latest()
                     ->get();
        
        return view('admin.guru.index', compact('guru'));
    })->name('admin.guru.index');
    
    // 2b. CREATE - Form Tambah Guru
    Route::get('/admin/guru/create', function () {
        return view('admin.guru.create');
    })->name('admin.guru.create');
    
    // 2c. STORE - Simpan Guru Baru
    Route::post('/admin/guru', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);
        
        $peranGuru = \App\Models\Peran::firstOrCreate(['nama_peran' => 'guru']);
        
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'peran_id' => $peranGuru->id,
        ]);
        
        return redirect()->route('admin.guru.index')
                         ->with('success', '✅ Akun Guru "' . $validated['name'] . '" berhasil ditambahkan!');
    })->name('admin.guru.store');
    
    // 2d. EDIT - Form Edit Guru
    Route::get('/admin/guru/{id}/edit', function ($id) {
        $guru = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'guru'))
                     ->findOrFail($id);
        
        return view('admin.guru.edit', compact('guru'));
    })->name('admin.guru.edit');
    
    // 2e. UPDATE - Update Data Guru
    Route::put('/admin/guru/{id}', function (Request $request, $id) {
        $guru = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
        ]);
        
        $guru->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        
        if (!empty($validated['password'])) {
            $guru->update(['password' => bcrypt($validated['password'])]);
        }
        
        return redirect()->route('admin.guru.index')
                         ->with('success', '✅ Data Guru "' . $validated['name'] . '" berhasil diupdate!');
    })->name('admin.guru.update');
    
    // 2f. DELETE - Hapus Guru
    Route::delete('/admin/guru/{id}', function ($id) {
        $guru = User::findOrFail($id);
        $namaGuru = $guru->name;
        $guru->delete();
        
        return redirect()->route('admin.guru.index')
                         ->with('success', '✅ Akun Guru "' . $namaGuru . '" berhasil dihapus!');
    })->name('admin.guru.destroy');
    
    
    // ==========================================
    // 3. KELOLA SISWA
    // ==========================================
    
    // 3a. INDEX - Tampilkan Daftar Siswa
    Route::get('/admin/siswa', function () {
        $siswa = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'siswa'))
                      ->with('peran')
                      ->latest()
                      ->get();
        
        return view('admin.siswa.index', compact('siswa'));
    })->name('admin.siswa.index');
    
    // 3b. CREATE - Form Tambah Siswa
    Route::get('/admin/siswa/create', function () {
        return view('admin.siswa.create');
    })->name('admin.siswa.create');
    
    // 3c. STORE - Simpan Siswa Baru
    Route::post('/admin/siswa', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);
        
        $peranSiswa = \App\Models\Peran::firstOrCreate(['nama_peran' => 'siswa']);
        
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'peran_id' => $peranSiswa->id,
        ]);
        
        return redirect()->route('admin.siswa.index')
                         ->with('success', '✅ Akun Siswa "' . $validated['name'] . '" berhasil ditambahkan!');
    })->name('admin.siswa.store');
    
    // 3d. EDIT - Form Edit Siswa
    Route::get('/admin/siswa/{id}/edit', function ($id) {
        $siswa = User::whereHas('peran', fn($q) => $q->where('nama_peran', 'siswa'))
                      ->findOrFail($id);
        
        return view('admin.siswa.edit', compact('siswa'));
    })->name('admin.siswa.edit');
    
    // 3e. UPDATE - Update Data Siswa
    Route::put('/admin/siswa/{id}', function (Request $request, $id) {
        $siswa = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
        ]);
        
        $siswa->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        
        if (!empty($validated['password'])) {
            $siswa->update(['password' => bcrypt($validated['password'])]);
        }
        
        return redirect()->route('admin.siswa.index')
                         ->with('success', '✅ Data Siswa "' . $validated['name'] . '" berhasil diupdate!');
    })->name('admin.siswa.update');
    
    // 3f. DELETE - Hapus Siswa
    Route::delete('/admin/siswa/{id}', function ($id) {
        $siswa = User::findOrFail($id);
        $namaSiswa = $siswa->name;
        $siswa->delete();
        
        return redirect()->route('admin.siswa.index')
                         ->with('success', '✅ Akun Siswa "' . $namaSiswa . '" berhasil dihapus!');
    })->name('admin.siswa.destroy');
    
    
    // ==========================================
    // 4. RESET QR CODE
    // ==========================================
    Route::post('/admin/qr/reset', function (Request $request) {
        // Reset sesi QR yang aktif
        $request->session()->forget('QR_ACTIVE');
        
        // Bisa tambahkan logic lain seperti generate kunci baru
        
        return redirect()->route('dashboard.admin')
                         ->with('success', '✅ Kunci QR Code berhasil direset! Semua sesi absensi diakhiri.');
    })->name('admin.qr.reset');
    
    
    // ==========================================
    // 5. LAPORAN & EXPORT
    // ==========================================
    
    // 5a. HALAMAN LAPORAN
    Route::get('/laporan/kehadiran', function () {
        // Ambil semua data absensi dengan relasi user
        $absensi = Absensi::with('user')->latest('tanggal')->latest('waktu')->get();
        
        // Hitung statistik
        $totalHadir = Absensi::where('status', 'hadir')->count();
        $totalIzin = Absensi::where('status', 'izin')->count();
        $totalAlpha = Absensi::where('status', 'alpha')->count();
        
        return view('admin.laporan', compact('absensi', 'totalHadir', 'totalIzin', 'totalAlpha'));
    })->name('laporan.kehadiran');
    
    // 5b. EXPORT LAPORAN (Excel/PDF)
    Route::get('/laporan/kehadiran/export/{type}', function ($type) {
        // Untuk saat ini, kita simulasikan export
        // Nanti bisa pakai Laravel Excel atau DomPDF
        
        if ($type === 'excel') {
            return redirect()->route('laporan.kehadiran')
                             ->with('success', '✅ Laporan Excel berhasil diunduh! (Simulasi - install Laravel Excel untuk fitur lengkap)');
        } elseif ($type === 'pdf') {
            return redirect()->route('laporan.kehadiran')
                             ->with('success', '✅ Laporan PDF berhasil diunduh! (Simulasi - install DomPDF untuk fitur lengkap)');
        }
        
        return back()->with('error', 'Format export tidak valid!');
    })->name('laporan.kehadiran.export');


    
});


// ==========================================
// E. RUTE SETUP OTOMATIS (UJI COBA)
// ==========================================
Route::get('/setup-siswa', function () {
    $roleSiswa = \App\Models\Peran::firstOrCreate(['nama_peran' => 'siswa']);
    $siswa = \App\Models\User::updateOrCreate(
        ['email' => 'siswa@sekolah.com'],
        ['name' => 'Budi Siswa', 'password' => bcrypt('password'), 'peran_id' => $roleSiswa->id]
    );
    Auth::login($siswa);
    return redirect()->route('dashboard');




});