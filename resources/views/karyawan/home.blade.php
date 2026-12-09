<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | PT Miestar</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* --- BACKGROUND GRADASI ORANYE COKLAT --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #b73e00, #3e2312);
            background-attachment: fixed;
            color: #ffffff;
        }

        /* --- NAVBAR --- */
        nav {
            background-color: #d9531e;
            padding: 16px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .nav-brand img {
            height: 45px;
            width: auto;
            object-fit: contain;
        }

        .nav-brand strong {
            color: white;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #ffd1a9;
        }

        .btn-admin {
            background-color: #1f2937;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background-color 0.2s, transform 0.2s;
            white-space: nowrap;
        }

        .btn-admin:hover {
            background-color: #111827;
            color: #ffd1a9;
            transform: translateY(-1px);
        }

        /* --- HERO BANNER (KOTAK GRADASI) --- */
        .hero {
            background: linear-gradient(135deg, #2d1e18, #3e2312);
            color: white;
            padding: 50px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            border-bottom: 4px solid #d9531e;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        .hero-text {
            max-width: 650px;
        }

        .hero-title-container {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .hero-title-container img {
            height: 65px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
        }

        .hero h1 {
            font-size: 38px;
            font-weight: 900;
            color: #ffffff;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
            color: #fff0e6;
            font-weight: bold;
        }

        .btn-primary {
            display: inline-block;
            background-color: #d9531e;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 800;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            border: 1px solid rgba(255, 209, 169, 0.3);
        }

        .btn-primary:hover {
            background-color: #e6602b;
            transform: translateY(-2px);
        }

        /* --- MAIN CONTENT --- */
        main {
            padding: 50px 7%;
            min-height: 60vh;
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-section {
            background: linear-gradient(135deg, #2d1e18, #3e2312);
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            margin-bottom: 40px;
            border-left: 8px solid #d9531e;
            border: 1px solid rgba(255, 209, 169, 0.1);
        }

        .welcome-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
        }

        .welcome-header img {
            height: 50px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        .welcome-header h2 {
            font-size: 26px;
            color: #ffffff;
            font-weight: 900;
        }

        .welcome-section p {
            color: #f7e9df;
            font-size: 15px;
            line-height: 1.6;
            font-weight: bold;
        }

        /* --- CARDS GRID --- */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: linear-gradient(135deg, #2d1e18, #3e2312);
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            border-top: 4px solid #d9531e;
            transition: transform 0.2s, box-shadow 0.2s;
            border-right: 1px solid rgba(255, 209, 169, 0.1);
            border-bottom: 1px solid rgba(255, 209, 169, 0.1);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(217, 83, 30, 0.4);
        }

        .card h3 {
            color: #ffffff;
            font-size: 20px;
            margin-bottom: 12px;
            font-weight: 900;
        }

        .card p {
            color: #f7e9df;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .card a {
            color: #ffd1a9;
            font-weight: 800;
            text-decoration: none;
            font-size: 14px;
        }

        .card a:hover {
            text-decoration: underline;
            color: #ffffff;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #1a110d;
            color: #f0e6df;
            text-align: center;
            padding: 25px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 40px;
            border-top: 2px solid #3e2312;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .hero {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <a href="{{ route('home') }}" class="nav-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo PT Miestar">
            <strong>PT MIESTAR</strong>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('karyawan.index') }}">Data Karyawan</a>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-admin">Admin</a>
    </nav>

    <!-- HERO BANNER -->
    <header class="hero">
        <div class="hero-text">
            <div class="hero-title-container">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Miestar">
                <h1>Welcome to PT Miestar</h1>
            </div>
            <p>Membangun kerja sama, mengembangkan potensi, dan memberikan pelayanan terbaik untuk mendukung pertumbuhan bisnis kuliner & restoran kami.</p>
            <a href="{{ route('about') }}" class="btn-primary">Kenali Perusahaan Kami</a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main>
        <section class="welcome-section">
            <div class="welcome-header">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Miestar">
                <h2>Selamat Datang di PT Miestar</h2>
            </div>
            <p>Website company profile resmi PT Miestar untuk mengenal profil restoran, layanan operasional, serta tim dan karyawan yang mendukung kegiatan usaha kami.</p>
        </section>

        <div class="grid">
            <div class="card">
                <h3>About Us</h3>
                <p>Kenali profil, visi, misi, dan nilai utama restoran kami.</p>
                <a href="{{ route('about') }}">Selengkapnya &rarr;</a>
            </div>

            <div class="card">
                <h3>Services</h3>
                <p>Lihat informasi mengenai layanan operasional dan produk unggulan perusahaan.</p>
                <a href="{{ route('services') }}">Selengkapnya &rarr;</a>
            </div>

            <div class="card">
                <h3>Data Karyawan</h3>
                <p>Lihat daftar karyawan dan crew restoran beserta foto dan informasinya.</p>
                <a href="{{ route('karyawan.index') }}">Lihat Data &rarr;</a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 PT Miestar. All Rights Reserved.
    </footer>

</body>
</html>