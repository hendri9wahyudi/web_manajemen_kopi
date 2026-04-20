<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kopi Oemah Tentrem')</title>
    <style>
        :root{
            --bg: #f6f1eb;
            --panel: rgba(255,255,255,.78);
            --panel-strong: #ffffff;
            --line: #e7ddd2;
            --text: #2d221c;
            --muted: #7c6b60;
            --primary: #6f4e37;
            --primary-dark: #553a29;
            --accent: #c8a27a;
            --danger: #b84c4c;
            --success: #2f7d4a;
            --shadow: 0 10px 30px rgba(83, 55, 35, 0.10);
            --radius: 22px;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(200,162,122,.18), transparent 25%),
                radial-gradient(circle at top right, rgba(111,78,55,.08), transparent 20%),
                linear-gradient(180deg, #f8f4ef 0%, #f4eee8 100%);
            color: var(--text);
        }

        a { text-decoration: none; color: inherit; }

        .app {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 270px 1fr;
        }

        .sidebar {
            padding: 26px 18px;
            border-right: 1px solid rgba(111,78,55,.08);
            background: rgba(255,255,255,.55);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
            padding: 12px 14px;
            border-radius: 18px;
            background: linear-gradient(135deg, #7b583f, #5f412f);
            color: #fff;
            box-shadow: var(--shadow);
        }

        .brand-badge {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
            background: rgba(255,255,255,.15);
        }

        .brand h1 {
            margin: 0;
            font-size: 16px;
            line-height: 1.2;
        }

        .brand p {
            margin: 2px 0 0;
            font-size: 12px;
            opacity: .85;
        }

        .nav-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            margin: 22px 10px 10px;
        }

        .nav {
            display: grid;
            gap: 8px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            color: #4b3b31;
            transition: .2s ease;
        }

        .nav a:hover,
        .nav a.active {
            background: #fff;
            box-shadow: var(--shadow);
            color: var(--primary-dark);
        }

        .main {
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-head h2 {
            margin: 0;
            font-size: 28px;
        }

        .page-head p {
            margin: 6px 0 0;
            color: var(--muted);
        }

        .user-box {
            background: var(--panel);
            border: 1px solid rgba(111,78,55,.08);
            box-shadow: var(--shadow);
            border-radius: 18px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #d4b08a, #a97854);
            color: white;
            font-weight: bold;
        }

        .user-box small {
            color: var(--muted);
            display: block;
            margin-top: 2px;
        }

        .card {
            background: var(--panel);
            border: 1px solid rgba(111,78,55,.08);
            box-shadow: var(--shadow);
            border-radius: var(--radius);
            padding: 22px;
            backdrop-filter: blur(10px);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .input, .textarea, .select {
            width: 100%;
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 16px;
            padding: 12px 14px;
            outline: none;
            transition: .2s ease;
            color: var(--text);
        }

        .input:focus, .textarea:focus, .select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(200,162,122,.18);
        }

        .textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            border: none;
            border-radius: 16px;
            padding: 12px 16px;
            cursor: pointer;
            font-weight: 600;
            transition: .2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary {
            background: linear-gradient(135deg, #7b583f, #5f412f);
            color: #fff;
            box-shadow: var(--shadow);
        }

        .btn-light {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--line);
        }

        .btn-danger {
            background: #fff3f3;
            color: var(--danger);
            border: 1px solid #f1cccc;
        }

        .btn-success {
            background: #ecfaf0;
            color: var(--success);
            border: 1px solid #caebd5;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #eee4d9;
            vertical-align: top;
        }

        th {
            font-size: 13px;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        tr:hover td {
            background: rgba(255,255,255,.45);
        }

        .badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #f1e4d8;
            color: #7a5238;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .form-grid {
            display: grid;
            gap: 18px;
        }

        .label {
            font-size: 14px;
            font-weight: 700;
            display: block;
            margin-bottom: 8px;
        }

        .error-text {
            color: #b84c4c;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 18px;
            font-weight: 600;
        }

        .alert-success {
            background: #edf9f0;
            color: #256c3d;
            border: 1px solid #cde7d4;
        }

        .alert-error {
            background: #fff2f2;
            color: #a84040;
            border: 1px solid #f0c8c8;
        }

        .empty-state {
            text-align: center;
            padding: 34px 18px;
            color: var(--muted);
        }

        .footer-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .pagination {
            margin-top: 18px;
        }

        @media (max-width: 992px) {
            .app { grid-template-columns: 1fr; }
            .sidebar {
                position: relative;
                height: auto;
                border-right: none;
                border-bottom: 1px solid rgba(111,78,55,.08);
            }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">☕</div>
            <div>
                <h1>Kopi Oemah Tentrem</h1>
                <p>Sistem Manajemen Kedai</p>
            </div>
        </div>

        <div class="nav-title">Menu Utama</div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span>🏠</span> <span>Dashboard</span>
            </a>

            <a href="{{ route('kategori-menu.index') }}" class="{{ request()->routeIs('kategori-menu.*') ? 'active' : '' }}">
                <span>📂</span> <span>Kategori Menu</span>
            </a>

            <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">
                <span>🍽️</span> <span>Menu</span>
            </a>

            <a href="{{ route('resep-menu.index') }}" class="{{ request()->routeIs('resep-menu.*') ? 'active' : '' }}">
                <span>🧪</span> <span>Resep Menu</span>
            </a>

            <a href="{{ route('bahan-baku.index') }}" class="{{ request()->routeIs('bahan-baku.*') ? 'active' : '' }}">
                <span>📦</span> <span>Bahan Baku</span>
            </a>

            <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <span>🚚</span> <span>Supplier</span>
            </a>

            <a href="{{ route('pembelian.index') }}" class="{{ request()->routeIs('pembelian.*') ? 'active' : '' }}">
                <span>🛒</span> <span>Pembelian / Restok</span>
            </a>

            <a href="{{ route('penjualan.index') }}" class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                <span>🧾</span> <span>Penjualan</span>
            </a>

            @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                <a href="{{ route('manajemen-user.index') }}" class="{{ request()->routeIs('manajemen-user.*') ? 'active' : '' }}">
                    <span>👥</span> <span>Manajemen User</span>
                </a>
            @endif

            @if(in_array(auth()->user()->role->nama_role, ['staff', 'kepala']))
                <a href="{{ route('profil.edit') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    <span>🙍</span> <span>Profil Saya</span>
                </a>
            @endif
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="page-head">
                <h2>@yield('page_title', 'Dashboard')</h2>
                <p>@yield('page_subtitle', 'Kelola operasional kedai dengan tampilan yang rapi dan nyaman.')</p>
            </div>

            <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                <div class="user-box">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->nama_user ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ auth()->user()->nama_user ?? '-' }}</strong>
                        <small>{{ auth()->user()->role->nama_role ?? '-' }}</small>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-light" type="submit">Logout</button>
                </form>
            </div>
        </div>

        <div class="nav-title">Laporan</div>
        <nav class="nav">
            <a href="{{ route('laporan.penjualan') }}" class="{{ request()->routeIs('laporan.penjualan') ? 'active' : '' }}">
                <span>📈</span> <span>Laporan Penjualan</span>
            </a>

            @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                <a href="{{ route('laporan.pembelian') }}" class="{{ request()->routeIs('laporan.pembelian') ? 'active' : '' }}">
                    <span>🛍️</span> <span>Laporan Pembelian</span>
                </a>
            @endif

            <a href="{{ route('laporan.stok-menipis') }}" class="{{ request()->routeIs('laporan.stok-menipis') ? 'active' : '' }}">
                <span>⚠️</span> <span>Stok Menipis</span>
            </a>
        </nav>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>