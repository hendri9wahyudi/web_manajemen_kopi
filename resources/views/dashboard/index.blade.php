<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Kopi Oemah Tentrem</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p>Selamat datang, {{ auth()->user()->nama_user }}</p>
    <p>Role: {{ auth()->user()->role->nama_role }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <hr>

    <ul>
        <li><a href="/dashboard">Dashboard</a></li>

        @if (in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <li>Menu & kategori</li>
            <li>Bahan baku & supplier</li>
        @endif

        @if (auth()->user()->role->nama_role === 'owner')
            <li>Manajemen user</li>
        @endif

        <li>Penjualan</li>
    </ul>
</body>
</html>