<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            display: flex;
        }

        .sidebar {
            width: 220px;
            background: #2ecc71;
            height: 100vh;
            padding: 20px;
            color: white;
        }

        .sidebar a {
            display: block;
            color: white;
            margin: 10px 0;
            text-decoration: none;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .navbar {
            background: #27ae60;
            padding: 10px;
            color: white;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>Admin</h3>

        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/jurusan">Jurusan</a>
        <a href="/admin/kelas">Kelas</a>
        <a href="/admin/siswa">Siswa</a>
        <a href="/admin/mapel">Mapel</a>
        <a href="/admin/user">User</a>
        <a href="{{ route('holiday.index') }}">Hari Libur</a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="content">
        <div class="navbar">
            Dashboard Admin
        </div>

        @yield('content')
    </div>

</body>
</html>
