
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - DompetKito</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --brown: #4b2926;
            --brown-light: #70433c;
            --cream: #f8f4ed;
            --text: #4b2926;
            --muted: #8a7b73;
            --border: #e5ddd2;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .auth-page {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            min-height: 100vh;
        }

        /* PANEL VISUAL */

        .visual-panel {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            min-height: 600px;
            padding: 48px 56px;
            overflow: hidden;
            color: #fffaf2;

            background-image:
                linear-gradient(
                    135deg,
                    rgba(75, 41, 38, 0.82),
                    rgba(75, 41, 38, 0.38) 55%,
                    rgba(75, 41, 38, 0.72)
                ),
                url('{{ asset('images/wallet-login.png') }}');

            background-size: cover;
            background-position: center;
        }

        .visual-panel::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(30, 15, 12, 0.12),
                transparent 40%,
                rgba(30, 15, 12, 0.25)
            );
            pointer-events: none;
        }

        .visual-content,
        .visual-footer {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: -0.5px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: #e4c99e;
            color: var(--brown);
            font-size: 23px;
            font-weight: bold;
            box-shadow: 0 8px 24px rgba(30, 15, 12, 0.15);
        }

        .visual-message {
            max-width: 540px;
            margin-top: 100px;
        }

        .visual-message .eyebrow {
            display: inline-block;
            margin-bottom: 22px;
            padding: 9px 15px;
            border: 1px solid rgba(255, 250, 242, 0.35);
            border-radius: 30px;
            background: rgba(255, 250, 242, 0.12);
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .visual-message h1 {
            margin: 0 0 22px;
            font-size: clamp(38px, 4.2vw, 62px);
            line-height: 1.12;
            letter-spacing: -2px;
        }

        .visual-message p {
            max-width: 420px;
            margin: 0;
            color: #f5e7dc;
            font-size: 16px;
            line-height: 1.8;
        }

        .visual-footer {
            color: rgba(255, 250, 242, 0.75);
            font-size: 12px;
        }

        /* PANEL FORM */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            background: #fffdf9;
        }

        .form-content {
            width: 100%;
            max-width: 440px;
            padding: 20px 0;
        }

        .form-brand {
            margin-bottom: 38px;
            font-size: 18px;
            font-weight: bold;
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .form-heading h2 {
            margin: 0 0 12px;
            font-size: 32px;
            letter-spacing: -1px;
        }

        .form-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .error-message {
            background: #fbe9e5;
            color: #9a3d32;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .error-message ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #6c5a54;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 15px 16px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fffdf9;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: #9a6a5d;
            box-shadow: 0 0 0 3px rgba(154, 106, 93, 0.12);
        }

        .field-hint {
            display: block;
            margin-top: 8px;
            font-size: 12px;
            color: #9a8b81;
        }

        .register-button {
            width: 100%;
            border: none;
            border-radius: 13px;
            padding: 16px;
            margin-top: 5px;
            background: #5a3532;
            color: #fffaf2;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .register-button:hover {
            background: #70433c;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin: 25px 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--brown);
            font-weight: bold;
            text-decoration: none;
            margin-left: 5px;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .mobile-switch {
            margin-top: 28px;
            text-align: center;
        }

        .mobile-switch a {
            color: var(--brown-light);
            font-size: 13px;
            text-decoration: none;
        }

        .mobile-switch a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .auth-page {
                grid-template-columns: 1fr 1fr;
            }

            .visual-panel {
                padding: 36px;
            }

            .form-panel {
                padding: 36px;
            }

            .visual-message h1 {
                font-size: 38px;
            }
        }

        @media (max-width: 700px) {
            .auth-page {
                grid-template-columns: 1fr;
            }

            .visual-panel {
                position: relative;
                height: auto;
                min-height: 280px;
                padding: 28px;
            }

            .visual-message {
                margin-top: 45px;
            }

            .visual-message h1 {
                font-size: 34px;
                letter-spacing: -1px;
            }

            .visual-message p {
                font-size: 14px;
            }

            .visual-footer {
                margin-top: 40px;
            }

            .form-panel {
                padding: 36px 24px;
            }

            .form-brand {
                margin-bottom: 30px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">

        <section class="visual-panel">
            <div class="visual-content">
                <div class="brand">
                    <div class="brand-logo">D</div>
                    <span>DompetKito</span>
                </div>

                <div class="visual-message">
                    <span class="eyebrow">Mulai perjalanan finansialmu</span>

                    <h1>Langkah kecil.<br>Keuangan lebih baik.</h1>

                    <p>
                        Buat akun DompetKito dan mulai catat pemasukan
                        serta pengeluaranmu dengan lebih teratur.
                    </p>
                </div>
            </div>

            <div class="visual-footer">
                © {{ date('Y') }} DompetKito · Kelola uang dengan lebih bijak
            </div>
        </section>

        <section class="form-panel">
            <div class="form-content">

                <div class="form-brand">
                    DompetKito
                </div>

                <div class="form-heading">
                    <h2>Buat Akun Baru</h2>
                    <p>Isi data berikut untuk mulai menggunakan DompetKito.</p>
                </div>

                @if($errors->any())
                    <div class="error-message">
                        <ul>
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Buat kata sandi"
                            autocomplete="new-password"
                            required
                        >
                        <span class="field-hint">
                            Minimal 6 karakter.
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            Ulangi Kata Sandi
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan ulang kata sandi"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="register-button">
                        Daftar Akun
                    </button>
                </form>

                <p class="login-link">
                    Sudah punya akun?
                    <a href="{{ route('login', ['mode' => 'desktop']) }}">
                        Login di sini
                    </a>
                </p>

                <div class="mobile-switch">
                    <a href="{{ route('register', ['mode' => 'mobile']) }}">
                        Beralih ke Versi Mobile
                    </a>
                </div>

            </div>
        </section>

    </main>
</body>
</html>
