<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Kehadiran - E-Learning Tadulako</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #28a745;
            --primary-dark: #1e7e34;
            --dark: #1e293b;
            --light: #f1f5f9;
            --danger: #dc3545;
            --warning: #ffc107;
            --gray-200: #e9ecef;
            --gray-700: #495057;
            --white: #ffffff;
            --shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--dark);
            color: var(--white);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        }

        .nav-menu {
            margin-top: 1rem;
        }

        .nav-item {
            list-style: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: .9rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: .3s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: var(--white);
            border-left-color: var(--primary);
        }

        .nav-link.active {
            background: rgba(35,165,60,0.25);
            color: var(--white);
            font-weight: 500;
            border-left-color: var(--primary);
        }

        .nav-link i {
            margin-right: .8rem;
            width: 24px;
        }

        /* Wrapper */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: var(--white);
            padding: 1.3rem 2rem;
            box-shadow: var(--shadow);
        }

        .main-content {
            padding: 2rem;
        }

        .card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: .9rem;
            border-bottom: 1px solid var(--gray-200);
        }

        th {
            background: var(--primary);
            color: var(--white);
            text-align: left;
        }

        .badge {
            padding: .35rem .7rem;
            border-radius: 12px;
            font-size: .8rem;
        }

        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger  { background: #f8d7da; color: #721c24; }

        .btn-group {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: .7rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: .3s;
        }

        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-danger  { background: var(--danger); color: var(--white); }

        .btn-primary:hover { background: var(--primary-dark); }
        .btn-danger:hover  { background: #bd2130; }
    </style>
</head>

<body>
<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>E-Learning Tadulako</h2>
            <p>Administrator Panel</p>
        </div>

        <ul class="nav-menu">

            <li class="nav-item">
                <a href="{{ route('dashboard.admin') }}"
                   class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.guru.index') }}"
                   class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Kelola Guru</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.siswa.index') }}"
                   class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Kelola Siswa</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('laporan.kehadiran') }}"
                   class="nav-link {{ request()->routeIs('laporan.kehadiran') ? 'active' : '' }}">
                    <i class="fas fa-file-excel"></i>
                    <span>Laporan & Export</span>
                </a>
            </li>

        </ul>

        <form action="{{ route('logout') }}" method="POST" style="padding:1rem;">
            @csrf
            <button type="submit" class="btn" style="width:100%;background:var(--danger);color:white;">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </form>
    </aside>


    <!-- MAIN -->
    <div class="main-wrapper">

        <header class="header">
            <h1>Laporan Kehadiran</h1>
        </header>

        <main class="main-content">

            <div class="card">

                @if($absensi->count() > 0)

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($absensi as $index => $abs)
                            <tr>
                                <td>{{ $index+1 }}</td>
                                <td>{{ $abs->user->name }}</td>
                                <td>{{ $abs->user->email }}</td>
                                <td>
                                    @if($abs->status == 'hadir')
                                        <span class="badge badge-success">Hadir</span>
                                    @elseif($abs->status == 'izin')
                                        <span class="badge badge-warning">Izin</span>
                                    @else
                                        <span class="badge badge-danger">Alpha</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($abs->tanggal)->format('d M Y') }}</td>
                                <td>{{ $abs->waktu }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="btn-group">
                        <a href="{{ route('laporan.kehadiran.export', 'excel') }}" class="btn btn-primary">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>

                        <a href="{{ route('laporan.kehadiran.export', 'pdf') }}" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>

                @else
                    <p style="text-align:center;color:var(--gray-700);padding:2rem;">
                        Tidak ada data absensi.
                    </p>
                @endif

            </div>

        </main>
    </div>
</div>
</body>
</html>
