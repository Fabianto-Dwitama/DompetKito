
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'DompetKito')</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f1e9;
            color: #4b2926;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background: #4b2926;
            color: #fffaf2;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 40px;
            color: #fffaf2;
        }

        .brand span {
            color: #e4c99e;
        }

        .nav-label {
            font-size: 11px;
            color: #c5a99c;
            margin: 0 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            padding: 12px;
            border-radius: 10px;
            color: #e5d5ca;
            font-size: 14px;
            transition: background 0.2s, color 0.2s;
        }

        .nav-link:hover {
            background: #67413a;
            color: #ffffff;
        }

        .nav-link.active {
            background: #e4c99e;
            color: #4b2926;
            font-weight: bold;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: 1px solid #8a5b52;
            border-radius: 10px;
            background: transparent;
            color: #e5d5ca;
            font-family: inherit;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .logout-button:hover {
            background: #67413a;
            color: #ffffff;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 24px;
        }

        /* Area utama */
        .main-area {
            flex: 1;
            min-width: 0;
        }

        /* Header */
        .topbar {
            min-height: 76px;
            background: #fffdf9;
            border-bottom: 1px solid #e8dfd3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 0 36px;
        }

        .topbar-title {
            font-size: 14px;
            color: #8a7b73;
        }

        .topbar-user {
            font-size: 14px;
            font-weight: bold;
            color: #4b2926;
            background: #f5f1e9;
            padding: 10px 16px;
            border-radius: 20px;
        }

        /* Konten halaman */
        .page-content {
            padding: 36px;
        }

        /* Kartu konten yang sudah ada */
        .content-card {
            background: #fffdf9;
            border: 1px solid #e8dfd3;
            border-radius: 20px;
            padding: 24px;
            color: #4b2926;
            box-shadow: 0 6px 20px rgba(75, 41, 38, 0.04);
        }

        .content-card h3 {
            margin-top: 0;
        }

        .content-card a {
            display: inline-block;
            background: #5a3532;
            color: #fffaf2;
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 14px;
        }

        .content-card a:hover {
            background: #70433c;
        }

        /* Tampilan layar kecil */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .topbar {
                padding: 0 20px;
            }

            .page-content {
                padding: 20px;
            }
        }

    </style>
</head>

<body>
    <div class="app-layout">

        <aside class="sidebar">
            <div class="brand">
                Dompet<span>Kito</span>
            </div>

            <p class="nav-label">Menu utama</p>

            <nav class="nav-menu">
                <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    Ringkasan
                </a>

                <a href="/transaksi" class="nav-link {{ request()->is('transaksi*') ? 'active' : '' }}">
                    Transaksi
                </a>

                <a href="/kantong" class="nav-link {{ request()->is('kantong*') ? 'active' : '' }}">
                    Kantong
                </a>

                <a href="/kategori" class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}">
                    Kategori
                </a>

                <a href="/laporan" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    Laporan
                </a>
            </nav>

                <div class="sidebar-bottom">
                    <p class="nav-label">Akun</p>

                    <nav class="nav-menu">
                        <a href="/profil" class="nav-link {{ request()->is('profil*') ? 'active' : '' }}">
                            Profil saya
                        </a>

                        <form action="/logout" method="POST">
                            @csrf

                            <button type="submit" class="logout-button">
                                Logout
                            </button>
                        </form>
                    </nav>
                </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-title">
                    @yield('page-heading', 'DompetKito')
                </div>

                <div class="topbar-user">
                    {{ auth()->user()->name }}
                </div>
            </header>

            <main class="page-content">
                @yield('content')
            </main>
        </div>

    </div>
</body>
</html>
