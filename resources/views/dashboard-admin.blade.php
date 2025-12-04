<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Administrator - E-Learning Tadulako</title>
    
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ========================================
           CSS VARIABLES & RESET
        ======================================== */
        :root {
            --primary: #28a745;
            --primary-dark: #1e7e34;
            --dark: #1e293b;
            --light: #f1f5f9;
            --danger: #dc3545;
            --info: #007bff;
            --warning: #ffc107;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-700: #495057;
            --shadow: 0 2px 8px rgba(0,0,0,0.1);
            --shadow-lg: 0 4px 16px rgba(0,0,0,0.15);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--gray-700);
            line-height: 1.6;
        }
        
        /* ========================================
           LAYOUT UTAMA (Flexbox)
        ======================================== */
        .app-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* ========================================
           SIDEBAR NAVIGASI
        ======================================== */
        .sidebar {
            width: 260px;
            background-color: var(--dark);
            color: var(--white);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.9;
        }
        
        .nav-menu {
            padding: 1.5rem 0;
        }
        
        .nav-item {
            list-style: none;
            margin-bottom: 0.5rem;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            border-left: 3px solid transparent;
        }
        
        .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: var(--white);
            border-left-color: var(--primary);
        }
        
        .nav-link.active {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--white);
            border-left-color: var(--primary);
            font-weight: 500;
        }
        
        .nav-link i {
            width: 24px;
            margin-right: 0.875rem;
            font-size: 1.1rem;
        }
        
        .logout-form {
            padding: 0 1.5rem 1.5rem;
        }
        
        .btn-logout {
            width: 100%;
            padding: 0.875rem;
            background-color: var(--danger);
            color: var(--white);
            border: none;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-logout:hover {
            background-color: #c82333;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .btn-logout i {
            margin-right: 0.5rem;
        }
        
        /* ========================================
           MAIN CONTENT AREA
        ======================================== */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        /* Header */
        .header {
            background-color: var(--white);
            padding: 1.25rem 2rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.75rem;
            color: var(--dark);
            font-weight: 600;
        }
        
        .header-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
            font-size: 1rem;
        }
        
        /* Main Content */
        .main-content {
            padding: 2rem;
            flex: 1;
        }
        
        /* Alert Success */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--primary);
        }
        
        .alert i {
            margin-right: 0.75rem;
            font-size: 1.2rem;
        }
        
        /* ========================================
           STATISTIK CARDS (4 Kolom)
        ======================================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-right: 1.25rem;
        }
        
        .stat-icon.primary {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--primary);
        }
        
        .stat-icon.info {
            background-color: rgba(0, 123, 255, 0.1);
            color: var(--info);
        }
        
        .stat-icon.warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }
        
        .stat-icon.danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }
        
        .stat-details h3 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }
        
        .stat-details p {
            font-size: 0.9rem;
            color: var(--gray-700);
        }
        
        /* ========================================
           DASHBOARD GRID (2 Kolom)
        ======================================== */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }
        
        .card {
            background-color: var(--white);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .card-header i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-right: 0.75rem;
        }
        
        .card-header h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        /* ========================================
           LOG AKTIVITAS
        ======================================== */
        .activity-item {
            display: flex;
            align-items: flex-start;
            padding: 1rem;
            border-left: 3px solid var(--primary);
            background-color: var(--gray-100);
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .activity-item:last-child {
            margin-bottom: 0;
        }
        
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--primary);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .activity-content h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }
        
        .activity-content p {
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 0.25rem;
        }
        
        .activity-time {
            font-size: 0.8rem;
            color: #999;
            font-style: italic;
        }
        
        /* ========================================
           GRAFIK PLACEHOLDER
        ======================================== */
        .chart-placeholder {
            background: linear-gradient(135deg, var(--gray-100) 0%, var(--gray-200) 100%);
            border-radius: 8px;
            padding: 3rem;
            text-align: center;
            margin-top: 1.25rem;
        }
        
        .chart-placeholder i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 1rem;
        }
        
        .chart-placeholder p {
            color: var(--gray-700);
            font-size: 0.95rem;
        }
        
        /* ========================================
           KONTROL & AKSES CEPAT
        ======================================== */
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 0.875rem;
            margin-bottom: 1.5rem;
        }
        
        .btn-action {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            background-color: var(--primary);
            color: var(--white);
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            width: 100%;
            text-align: left;
        }
        
        .btn-action:hover {
            background-color: var(--primary-dark);
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        .btn-action i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }
        
        .btn-action.warning {
            background-color: var(--warning);
            color: var(--dark);
        }
        
        .btn-action.warning:hover {
            background-color: #e0a800;
        }
        
        .btn-action.info {
            background-color: var(--info);
        }
        
        .btn-action.info:hover {
            background-color: #0056b3;
        }
        
        /* ========================================
           INFO AKUN
        ======================================== */
        .info-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            background-color: var(--gray-100);
            border-radius: 6px;
            margin-bottom: 0.75rem;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-item i {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--primary);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.875rem;
            flex-shrink: 0;
        }
        
        .info-item div strong {
            display: block;
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 0.125rem;
        }
        
        .info-item div span {
            font-size: 0.9rem;
            color: var(--dark);
            font-weight: 500;
        }
        
        /* ========================================
           RESPONSIVE
        ======================================== */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-wrapper {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        
        <!-- ========================================
             SIDEBAR NAVIGASI
        ======================================== -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>E-Learning Tadulako</h2>
                <p>Administrator Panel</p>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('dashboard.admin') }}" class="nav-link active">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.guru.index') }}" class="nav-link">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Kelola Guru</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.siswa.index') }}" class="nav-link">
                        <i class="fas fa-user-graduate"></i>
                        <span>Kelola Siswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan.kehadiran') }}" class="nav-link">
                        <i class="fas fa-file-excel"></i>
                        <span>Laporan & Export</span>
                    </a>
                </li>
            </ul>
            
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Keluar
                </button>
            </form>
        </aside>
        
        <!-- ========================================
             MAIN CONTENT WRAPPER
        ======================================== -->
        <div class="main-wrapper">
            
            <!-- Header -->
            <header class="header">
                <h1>Dashboard Administrator</h1>
                <div class="header-user">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ Auth::user()->name ?? 'Administrator Utama' }}</strong>
                        <p style="font-size: 0.85rem; color: #999; margin: 0;">Administrator</p>
                    </div>
                </div>
            </header>
            
            <!-- Main Content -->
            <main class="main-content">
                
                <!-- Alert Success (Jika ada session success) -->
                @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                
                <!-- ========================================
                     BARIS STATISTIK (4 Kolom)
                ======================================== -->
                <div class="stats-grid">
                    <!-- Stat Card 1: Total Guru -->
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-details">
                            <h3>{{ $totalGuru ?? '0' }}</h3>
                            <p>Total Guru</p>
                        </div>
                    </div>
                    
                    <!-- Stat Card 2: Total Siswa -->
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-details">
                            <h3>{{ $totalSiswa ?? '0' }}</h3>
                            <p>Total Siswa</p>
                        </div>
                    </div>
                    
                    <!-- Stat Card 3: Tugas Aktif -->
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-details">
                            <h3>{{ $tugasAktif ?? '0' }}</h3>
                            <p>Tugas Aktif</p>
                        </div>
                    </div>
                    
                    <!-- Stat Card 4: Total Materi -->
                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-details">
                            <h3>{{ $totalMateri ?? '0' }}</h3>
                            <p>Total Materi</p>
                        </div>
                    </div>
                </div>
                
                <!-- ========================================
                     DASHBOARD GRID (2 Kolom)
                ======================================== -->
                <div class="dashboard-grid">
                    
                    <!-- Kolom Kiri (2fr) -->
                    <div>
                        <!-- Log Aktivitas Terbaru -->
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-history"></i>
                                <h3>Log Aktivitas Terbaru</h3>
                            </div>
                            
                            @php
                                // Ambil data aktivitas terbaru dari database
                                $recentUsers = \App\Models\User::with('peran')->latest()->take(3)->get();
                                $recentTugas = \App\Models\Tugas::latest()->take(1)->first();
                            @endphp
                            
                            @forelse($recentUsers as $user)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Akun {{ ucfirst($user->peran->nama_peran ?? 'User') }} Terdaftar</h4>
                                    <p>{{ $user->name }} ({{ $user->email }})</p>
                                    <span class="activity-time">{{ $user->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            @empty
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Sistem E-Learning Aktif</h4>
                                    <p>Dashboard Administrator siap digunakan</p>
                                    <span class="activity-time">Hari ini</span>
                                </div>
                            </div>
                            @endforelse
                            
                            @if($recentTugas)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-tasks"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Tugas Baru Dibuat</h4>
                                    <p>{{ $recentTugas->judul }} - {{ $recentTugas->mapel }}</p>
                                    <span class="activity-time">{{ $recentTugas->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Grafik Statistik -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <i class="fas fa-chart-line"></i>
                                <h3>Grafik Statistik Pengguna Bulanan</h3>
                            </div>
                            
                            <div class="chart-placeholder">
                                <i class="fas fa-chart-area"></i>
                                <p>Grafik akan ditampilkan di sini menggunakan Chart.js atau library lainnya</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kolom Kanan (1fr) -->
                    <div>
                        <!-- Kontrol & Akses Cepat -->
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-bolt"></i>
                                <h3>Kontrol & Akses Cepat</h3>
                            </div>
                            
                            <div class="quick-actions">
                                <a href="{{ route('admin.guru.create') }}" class="btn-action">
                                    <i class="fas fa-user-plus"></i>
                                    Tambah Akun Guru
                                </a>
                                
                                <a href="{{ route('admin.siswa.create') }}" class="btn-action">
                                    <i class="fas fa-user-graduate"></i>
                                    Tambah Akun Siswa
                                </a>
                                
                                <form method="POST" action="{{ route('admin.qr.reset') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-action warning" onclick="return confirm('Yakin ingin mereset QR Code? Semua sesi absensi akan diakhiri.')">
                                        <i class="fas fa-sync-alt"></i>
                                        Reset Kunci QR Code
                                    </button>
                                </form>
                                
                                <a href="{{ route('laporan.kehadiran.export', 'excel') }}" class="btn-action info">
                                    <i class="fas fa-download"></i>
                                    Export Laporan Excel
                                </a>
                            </div>
                        </div>
                        
                        <!-- Info Akun Administrator -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <i class="fas fa-user-shield"></i>
                                <h3>Info Akun Administrator</h3>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <strong>Nama Lengkap</strong>
                                    <span>{{ Auth::user()->name ?? 'Administrator Utama' }}</span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <span>{{ Auth::user()->email ?? 'admin@sekolah.com' }}</span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <div>
                                    <strong>Login Terakhir</strong>
                                    <span>{{ now()->format('d F Y, H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
            </main>
            
        </div>
        
    </div>
</body>
</html>