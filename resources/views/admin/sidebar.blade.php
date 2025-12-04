<ul class="nav-menu">
    <li class="nav-item">
        <a href="{{ route('dashboard.admin') }}" class="nav-link">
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
    <!-- 🔥 Selesai -->
</ul>
