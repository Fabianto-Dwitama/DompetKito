
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div><label>Email:</label><br><input type="email" name="email" value="{{ old('email') }}" required></div><br>
        <div><label>Kata Sandi:</label><br><input type="password" name="password" required></div><br>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        <a href="mode=mobile">Versi HP</a>
    <title>Login - DompetKito</title>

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

        .login-container {
            width: 100%;
            max-width: 520px;
            background: #fffdf9;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(75, 41, 38, 0.10);
        }

        .login-header {
            background: linear-gradient(135deg, #4b2926, #70433c);
            color: #fffaf2;
            padding: 34px 32px 58px;
            border-radius: 0 0 30px 30px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 34px;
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

        .login-header h1 {
            margin: 0 0 10px;
            font-size: 30px;
        }

        .login-header p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #f0ded3;
        }

        .login-form-card {
            background: #fffdf9;
            margin: -28px 22px 24px;
            padding: 30px 28px;
            border-radius: 24px;
            position: relative;
        }

        .message {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .message.success {
            background: #eaf4e9;
            color: #38613c;
        }

        .message.error {
            background: #fbe9e5;
            color: #9a3d32;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 10px;
            color: #6c5a54;
        }

        .form-group input {
            width: 100%;
            padding: 16px 17px;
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

        .login-button {
            width: 100%;
            border: none;
            border-radius: 15px;
            padding: 16px;
            margin-top: 4px;
            background: #5a3532;
            color: #fffaf2;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #70433c;
        }

        .register-link {
            text-align: center;
            margin: 28px 0 0;
            font-size: 13px;
            color: #8a7b73;
        }

        .register-link a {
            color: #4b2926;
            font-weight: bold;
            text-decoration: none;
            margin-left: 5px;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-header {
                padding: 28px 22px 52px;
            }

            .brand {
                font-size: 17px;
            }

            .brand-logo {
                width: 38px;
                height: 38px;
            }

            .login-header h1 {
                font-size: 26px;
            }

            .login-form-card {
                margin: -25px 12px 16px;
                padding: 25px 20px;
            }

            .version-label {
                font-size: 11px;
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">

        <header class="login-header">
            <div class="brand-row">
                <div class="brand">
                    <div class="brand-logo">D</div>
                    <span>DompetKito</span>
                </div>

                <div class="version-label">
                    Versi Laptop
                </div>
            </div>

            <h1>Selamat Datang</h1>
            <p>Masuk untuk mencatat pemasukan dan pengeluaranmu.</p>
        </header>

        <div class="login-form-card">

            @if(session('success'))
                <div class="message success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="message error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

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
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Akun
                </button>
            </form>

            <p class="register-link">
                Belum punya akun?
                <a href="{{ route('register', ['mode' => 'desktop']) }}">Daftar di sini</a>
            </p>

            <p style="margin-top: 20px; text-align: center;">
                <a href="{{ route('login', ['mode' => 'mobile']) }}"
                style="color: #70433c; font-size: 14px;">
                    Beralih ke Versi Mobile
                </a>
            </p>

        </div>
    </div>
>>>>>>> origin/Testing
</body>
</html>
