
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

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f5f1e9;
            color: #4b2926;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 520px;
            background: #fffdf9;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(75, 41, 38, 0.10);
        }

        .register-header {
            background: linear-gradient(135deg, #4b2926, #70433c);
            color: #fffaf2;
            padding: 32px 32px 56px;
            border-radius: 0 0 30px 30px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 30px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: bold;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #e4c99e;
            color: #4b2926;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .version-label {
            background: rgba(255, 255, 255, 0.12);
            padding: 9px 14px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .register-header h1 {
            margin: 0 0 10px;
            font-size: 28px;
        }

        .register-header p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #f0ded3;
        }

        .register-form-card {
            background: #fffdf9;
            margin: -28px 22px 24px;
            padding: 28px;
            border-radius: 24px;
            position: relative;
        }

        .form-intro {
            margin: 0 0 22px;
            font-size: 14px;
            color: #8a7b73;
            line-height: 1.5;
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
            font-size: 13px;
            margin-bottom: 9px;
            color: #6c5a54;
        }

        .form-group input {
            width: 100%;
            padding: 15px 16px;
            border: 1px solid #e5ddd2;
            border-radius: 15px;
            background: #fffdf9;
            color: #4b2926;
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
            border-radius: 15px;
            padding: 16px;
            margin-top: 5px;
            background: #5a3532;
            color: #fffaf2;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .register-button:hover {
            background: #70433c;
        }

        .login-link {
            text-align: center;
            margin: 25px 0 0;
            font-size: 13px;
            color: #8a7b73;
        }

        .login-link a {
            color: #4b2926;
            font-weight: bold;
            text-decoration: none;
            margin-left: 5px;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .register-header {
                padding: 27px 22px 52px;
            }

            .brand {
                font-size: 17px;
            }

            .brand-logo {
                width: 38px;
                height: 38px;
            }

            .register-header h1 {
                font-size: 25px;
            }

            .register-form-card {
                margin: -25px 12px 16px;
                padding: 24px 20px;
            }

            .version-label {
                font-size: 11px;
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">

        <header class="register-header">
            <div class="brand-row">
                <div class="brand">
                    <div class="brand-logo">D</div>
                    <span>DompetKito</span>
                </div>

                <div class="version-label">
                    Versi Laptop
                </div>
            </div>

            <h1>Buat Akun Baru</h1>
            <p>Mulai catat dan pantau keuangan pribadimu.</p>
        </header>

        <div class="register-form-card">

            <p class="form-intro">
                Isi data berikut untuk membuat akun DompetKito.
            </p>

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
                <a href="{{ route('login', ['mode' => 'desktop']) }}">Login di sini</a>
            </p>

            <p style="margin-top: 20px; text-align: center;">
                <a href="{{ route('register', ['mode' => 'mobile']) }}"
                style="color: #70433c; font-size: 14px;">
                    Beralih ke Versi Mobile
                </a>
            </p>

        </div>
    </div>
</body>
</html>
