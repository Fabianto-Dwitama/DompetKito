<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DompetKito')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #FBF9F6;
            color: #3B2314;
            -webkit-font-smoothing: antialiased;
        }
        .layout { display: flex; min-height: 100vh; }

        /* Sidebar Espresso selaras dengan header mobile */
        .sidebar {
            width: 268px;
            background: #5C3419;
            color: #FBF9F6;
            padding: 26px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            box-shadow: 4px 0 24px rgba(59, 35, 20, 0.08);
        }

        /* Logo D DompetKito persis seperti mobile */
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 6px 22px;
            border-bottom: 1px solid rgba(243, 230, 216, 0.14);
            margin-bottom: 22px;
            text-decoration: none;
            color: inherit;
        }
        .brand-logo-box {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #DFB88F;
            color: #3B2314;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            flex-shrink: 0;
        }
        .brand-text {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #FFFFFF;
            line-height: 1.1;
        }
        .brand-text span { color: #DFB88F; }
        .brand-sub {
            font-size: 11px;
            color: #D8C2AE;
            margin-top: 2px;
        }

        .nav-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #C9AE96;
            margin: 0 0 10px 10px;
        }
        .nav-menu { display: flex; flex-direction: column; gap: 6px; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 14px;
            color: #F3E6D8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.18s ease;
        }
        .nav-link svg { width: 19px; height: 19px; flex-shrink: 0; opacity: 0.85; }
        .nav-link:hover { background: rgba(255, 255, 255, 0.08); color: #FFFFFF; }
        .nav-link.active {
            background: #F3E6D8;
            color: #3B2314;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        .nav-link.active svg { opacity: 1; color: #5C3419; }

        .sidebar-bottom {
            border-top: 1px solid rgba(243, 230, 216, 0.14);
            padding-top: 18px;
        }
        .logout-btn {
            width: 100%;
            margin-top: 10px;
            padding: 11px 14px;
            border: 1px solid rgba(223, 184, 143, 0.35);
            border-radius: 14px;
            background: rgba(59, 35, 20, 0.45);
            color: #F3E6D8;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.18s ease;
        }
        .logout-btn:hover { background: #7F2D2D; border-color: #9B3B3B; color: #FFFFFF; }

        /* Area Konten Utama */
        .main-area {
            flex: 1;
            padding: 28px 34px;
            background-color: #FBF9F6;
            background-image: linear-gradient(rgba(251, 249, 246, 0.88), rgba(251, 249, 246, 0.94)), url('{{ asset('images/wallet-login.png') }}');
            background-size: cover;
            background-position: center;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 26px;
            padding-bottom: 18px;
            border-bottom: 1px solid #EADFD3;
        }
        .topbar h1 { margin: 0; font-size: 24px; font-weight: 800; color: #3B2314; letter-spacing: -0.3px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .mode-switch {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 99px;
            background: #F3E6D8;
            color: #5C3419;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #E2CEB8;
        }
        .mode-switch:hover { background: #DFB88F; color: #3B2314; }
        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFFFFF;
            border: 1px solid #EADFD3;
            padding: 7px 14px;
            border-radius: 99px;
            font-size: 13px;
            font-weight: 600;
            color: #3B2314;
        }
        .user-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #5C3419;
            color: #DFB88F;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .content-card {
            background: #FFFFFF;
            border: 1px solid #EADFD3;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 6px 24px rgba(92, 52, 25, 0.05);
        }
        @media (max-width: 900px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; }
            .main-area { padding: 20px 16px; }
        }
    </style>
</head>

<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <a href="/dashboard" class="brand-wrap">
                    <div class="brand-logo-box">D</div>
                    <div>
                        <div class="brand-text">Dompet<span>Kito</span></div>
                        <div class="brand-sub">Keuangan Pribadi Teratur</div>
                    </div>
                </a>

                <p class="nav-label">Menu Utama</p>
                <nav class="nav-menu">
                    <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a href="/transaksi" class="nav-link {{ request()->is('transaksi*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <span>Transaksi</span>
                    </a>

                    <a href="/kantong" class="nav-link {{ request()->is('kantong*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>Kantong</span>
                    </a>

                    <a href="/kategori" class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Kategori</span>
                    </a>

                    <a href="/laporan" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <p class="nav-label">Akun</p>
                <nav class="nav-menu">
                    <a href="/profil" class="nav-link {{ request()->is('profil*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profil Saya</span>
                    </a>
                </nav>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-area">
            <div class="topbar">
                <h1>@yield('page-heading', 'Beranda')</h1>
                <div class="topbar-right">
                    <a href="/dashboard?mode=mobile" class="mode-switch" title="Pindah ke Tampilan HP">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Mode HP</span>
                    </a>
                    <div class="user-chip">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                        <span>{{ auth()->user()->name ?? 'Pengguna' }}</span>
                    </div>
                </div>
            </div>

            @yield('content')
        </main>
    </div>
</body>
</html>
