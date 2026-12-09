<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin | {{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top left, rgba(217, 83, 30, 0.35), transparent 45%),
                        linear-gradient(135deg, #1b1619, #2a1816 55%, #161318);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1f2937;
        }
        .login-card {
            width: 100%;
            max-width: 390px;
            background: #ffffff;
            border-radius: 14px;
            padding: 34px 32px;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.45);
        }
        .brand-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #c83e4d;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        h1 {
            margin: 0 0 6px 0;
            font-size: 24px;
            font-weight: 800;
            color: #111827;
        }
        .subtitle {
            margin: 0 0 22px 0;
            font-size: 13px;
            color: #6b7280;
        }
        .alert-box {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-bottom: 16px;
        }
        .alert-error {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background-color: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px 13px;
            font-size: 14px;
            color: #111827;
            background-color: #eef2f7;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s, background-color 0.2s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            background-color: #ffffff;
            border-color: #c83e4d;
        }
        .btn-login {
            width: 100%;
            padding: 11px 16px;
            margin-top: 6px;
            background-color: #c83e4d;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.15s;
        }
        .btn-login:hover {
            background-color: #b03240;
        }
        .btn-login:active {
            transform: scale(0.99);
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: 12.5px;
            color: #6b7280;
            text-decoration: none;
        }
        .back-link:hover {
            color: #111827;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-label">{{ strtoupper($profil['nama_perusahaan'] ?? 'PT MIESTAR') }}</div>
        <h1>Masuk Admin</h1>
        <p class="subtitle">Kelola menu, karyawan dan konten website.</p>

        @if(session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-box alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-box alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@miestar.com"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Kata sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke website</a>
    </div>

</body>
</html>