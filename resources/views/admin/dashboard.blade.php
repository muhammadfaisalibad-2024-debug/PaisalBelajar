<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
        }
        header {
            background: #007bff;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        h1 { margin: 0; }
        a {
            text-decoration: none;
            color: #007bff;
        }
        .container {
            padding: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin: 10px 0;
        }
        .logout {
            color: white;
            background: #dc3545;
            padding: 8px 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<header>
    <h1>Dashboard Admin</h1>
    <div>
        <span>Halo, {{ $user->nama ?? $user->email }}</span>
        <a class="logout" href="{{ url('/logout') }}">Logout</a>
    </div>
</header>

<div class="container">
    <div class="card">
        <h2>Data Master</h2>
        <ul>
            <li><a href="{{ url('/admin/jenis-hewan') }}">Daftar Jenis Hewan</a></li>
            <li><a href="{{ url('/admin/ras-hewan') }}">Daftar Ras Hewan</a></li>
            <li><a href="{{ url('/admin/kategori') }}">Daftar Kategori</a></li>
            <li><a href="{{ url('/admin/kategori-klinis') }}">Daftar Kategori Klinis</a></li>
            <li><a href="{{ url('/admin/kode-tindakan-terapi') }}">Daftar Kode Tindakan Terapi</a></li>
            <li><a href="{{ url('/admin/pet') }}">Daftar Pet</a></li>
            <li><a href="{{ url('/admin/pemilik') }}">Daftar Pemilik</a></li>
            <li><a href="{{ url('/admin/role') }}">Daftar Role</a></li>
            <li><a href="{{ url('/admin/role-user') }}">Daftar Role User</a></li>
            <li><a href="{{ url('/admin/user') }}">Daftar User</a></li>
        </ul>
    </div>
</div>

</body>
</html>
