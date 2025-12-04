<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Siswa - E-Learning Tadulako</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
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
            --gray-700: #495057;
            --shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
        }
        
        .app-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* SIDEBAR (sama seperti dashboard) */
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
        }
        
        .sidebar-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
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
        }
        
        .btn-logout i {
            margin-right: 0.5rem;
        }
        
        /* MAIN CONTENT */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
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
        
        .main-content {
            padding: 2rem;
            flex: 1;
        }
        
        /* ALERT */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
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
        
        /* CARD */
        .card {
            background-color: var(--white);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }
        
        .card-header-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .card-header-action h2 {
            font-size: 1.5rem;
            color: var(--dark);
            font-weight: 600;
        }
        
        .btn-primary {
            padding: 0.75rem 1.5rem;
            background-color: var(--primary);
            color: var(--white);
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        /* TABLE */
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background-color: var(--primary);
            color: var(--white);
        }
        
        thead th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        tbody tr {
            border-bottom: 1px solid var(--gray-200);
            transition: background-color 0.2s;
        }
        
        tbody tr:hover {
            background-color: var(--gray-100);
        }
        
        tbody td {
            padding: 1rem;
            color: var(--gray-700);
        }
        
        .badge {
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        /* ACTION BUTTONS */
        .btn-action-group {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.5rem 0.875rem;
            border: none;
            border-radius: 5px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
        }
        
        .btn-warning {
            background-color: var(--warning);
            color: var(--dark);
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-1px);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--gray-700);
        }
        
        .empty-state i {
            font-size: 4rem;
            color: var(--gray-200);
            margin-bottom: 1rem;
        }
        
        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }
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
                    <a href="{{ route('dashboard.admin') }}" class="nav-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.siswa.index') }}" class="nav-link active">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Kelola Siswa</span>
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
        
        <!-- MAIN CONTENT -->
        <div class="main-wrapper">
            <header class="header">
                <h1>Kelola Siswa</h1>
            </header>
            
            <main class="main-content">
                
                @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                
                <div class="card">
                    <div class="card-header-action">
                        <h2><i class="fas fa-chalkboard-teacher" style="color: var(--primary); margin-right: 0.5rem;"></i> Daftar Siswa</h2>
                        <a href="{{ route('admin.siswa.create') }}" class="btn-primary">
                            <i class="fas fa-plus"></i>
                            Tambah Siswa Baru
                        </a>
                    </div>
                    
                    @if($siswa->count() > 0)
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Peran</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswa as $index => $g)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $g->name }}</strong></td>
                                    <td>{{ $g->email }}</td>
                                    <td><span class="badge badge-success">Siswa</span></td>
                                    <td>{{ $g->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="btn-action-group">
                                            <a href="{{ route('admin.siswa.edit', $g->id) }}" class="btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.siswa.destroy', $g->id) }}" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus {{ $g->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-users-slash"></i>
                        <p>Belum ada data siswa terdaftar</p>
                        <a href="{{ route('admin.siswa.create') }}" class="btn-primary">
                            <i class="fas fa-plus"></i>
                            Tambah Siswa Pertama
                        </a>
                    </div>
                    @endif
                </div>
                
            </main>
        </div>
        
    </div>
</body>
</html>