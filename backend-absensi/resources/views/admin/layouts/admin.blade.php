<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | E-Presensi SMK Darun Najah</title>

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logoDn.jpeg') }}">

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4C9F38;
            --secondary: #2E5AAC;
            --dark: #1e293b;
            --light: #f8fafc;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR STYLE */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--dark);
            color: #94a3b8;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 25px 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            background: rgba(0,0,0,0.1);
        }

        .sidebar-header img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
            margin-right: 12px;
            border: 2px solid rgba(255,255,255,0.2);
        }

        .sidebar-header h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            flex-grow: 1;
            padding: 20px 0;
            overflow-y: auto;
        }

        .menu-label {
            padding: 10px 25px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 1.2px;
        }

        .sidebar-menu a {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            transition: 0.2s;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .sidebar-menu a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .sidebar-menu a:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
        }

        .sidebar-menu a.active {
            color: #fff;
            background: var(--primary);
            box-shadow: 0 4px 12px rgba(76, 159, 56, 0.3);
        }

        /* MAIN CONTENT */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            background: #fff;
            height: 70px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .page-title h4 {
            margin: 0;
            font-weight: 700;
            color: var(--dark);
            font-size: 1.25rem;
        }

        .user-nav {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 50px;
            transition: 0.2s;
        }

        .user-nav:hover {
            background: #f8fafc;
        }

        .user-img {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .content-body {
            padding: 30px;
            flex-grow: 1;
        }

        /* Footer */
        .footer {
            padding: 20px 30px;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('img/logoDn.jpeg') }}" alt="Logo" class="rounded-circle shadow-sm border border-2 border-white-50">
            <div>
                <h5 class="mb-0 text-white fw-bold">E-Presensi</h5>
                <small class="text-white-50" style="font-size: 0.65rem; letter-spacing: 1px;">SMK DARUN NAJAH</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <a href="/admin/dashboard" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>

            <div class="menu-label">Master Data</div>
            <a href="/admin/jurusan" class="{{ Request::is('admin/jurusan*') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i> <span>Jurusan</span>
            </a>
            <a href="/admin/kelas" class="{{ Request::is('admin/kelas*') ? 'active' : '' }}">
                <i class="fas fa-door-open"></i> <span>Kelas</span>
            </a>
            <a href="/admin/mapel" class="{{ Request::is('admin/mapel*') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> <span>Mata Pelajaran</span>
            </a>

            <div class="menu-label">Civitas Akademika</div>
            <a href="/admin/guru" class="{{ Request::is('admin/guru*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> <span>Data Guru</span>
            </a>
            <a href="/admin/siswa" class="{{ Request::is('admin/siswa*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> <span>Data Siswa</span>
            </a>

            <div class="menu-label">Laporan & Monitoring</div>
            <a href="/admin/presensi-guru" class="{{ Request::is('admin/presensi-guru*') ? 'active' : '' }}">
                <i class="fas fa-user-check"></i> <span>Laporan Presensi Guru</span>
            </a>
            <a href="/admin/absensi" class="{{ Request::is('admin/absensi*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> <span>Laporan Absensi Siswa</span>
            </a>

            <div class="menu-label">Sistem</div>
            <a href="/admin/user" class="{{ Request::is('admin/user*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> <span>Manajemen User</span>
            </a>
            <a href="/admin/holiday" class="{{ Request::is('admin/holiday*') ? 'active' : '' }}">
                <i class="fas fa-calendar-times"></i> <span>Hari Libur</span>
            </a>
            <a href="/admin/settings" class="{{ Request::is('admin/settings*') ? 'active' : '' }}">
                <i class="fas fa-cogs"></i> <span>Pengaturan Sekolah</span>
            </a>
        </div>
    </div>

    <!-- MAIN WRAPPER -->
    <div class="main-wrapper">
        <!-- NAVBAR -->
        <nav class="top-navbar">
            <div class="page-title">
                <h4>@yield('title')</h4>
            </div>

            <div class="dropdown">
                <div class="user-nav dropdown-toggle" id="userMenu" data-bs-toggle="dropdown">
                    <div class="user-text d-none d-sm-block text-end me-2">
                        <div class="fw-bold text-dark small" style="line-height: 1;">{{ auth()->user()->name }}</div>
                        <small class="text-muted" style="font-size: 10px;">{{ strtoupper(auth()->user()->role) }}</small>
                    </div>
                    <div class="user-img">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 mt-3" style="border-radius: 12px; min-width: 200px;">
                    <li class="px-3 py-2 border-bottom mb-2">
                        <div class="fw-bold small">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 11px;">{{ auth()->user()->email }}</div>
                    </li>
                    <li><a class="dropdown-item py-2" href="{{ url('admin/profile') }}"><i class="fas fa-user-circle me-2"></i> Profil Saya</a></li>
                    <li><a class="dropdown-item py-2" href="{{ url('admin/settings') }}"><i class="fas fa-cog me-2"></i> Pengaturan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="/admin/logout" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-2">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- CONTENT -->
        <div class="content-body">
            @yield('content')
        </div>

        <!-- FOOTER -->
        <div class="footer">
            &copy; {{ date('Y') }} <strong>SMK Darun Najah</strong>. All rights reserved.
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
