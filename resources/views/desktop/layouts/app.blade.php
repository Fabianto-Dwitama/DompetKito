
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
            background: #171918;
            color: #f3f4f0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background: #1d201e;
            border-right: 1px solid #303431;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .brand span {
            color: #a5d6b5;
        }

        .nav-label {
            font-size: 11px;
            color: #858b85;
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
            border-radius: 8px;
            color: #a6aaa5;
            font-size: 14px;
        }

        .nav-link:hover {
            background: #292e2a;
            color: #f3f4f0;
        }

        .nav-link.active {
            background: #294b3a;
            color: #ffffff;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 24px;
        }

        .main-area {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 76px;
            border-bottom: 1px solid #303431;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
        }

        .topbar-title {
            font-size: 14px;
            color: #a6aaa5;
        }

        .page-content {
            padding: 36px;
        }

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
                <a href="{{ route('dashboard') }}" class="nav-link">
                    Ringkasan
                </a>

                <a href="#" class="nav-link">
                    Transaksi
                </a>

                <a href="#" class="nav-link">
                    Kantong
                </a>

                <a href="#" class="nav-link">
                    Laporan
                </a>
            </nav>

            <div class="sidebar-bottom">
                <p class="nav-label">Akun</p>

                <nav class="nav-menu">
                    <a href="{{ route('profile.edit') }}" class="nav-link">
                        Profil saya
                    </a>
            </nav>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-title">
                    @yield('page-heading', 'DompetKito')
                </div>

                <div>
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
