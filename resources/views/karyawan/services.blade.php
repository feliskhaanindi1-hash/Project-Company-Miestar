<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | PT Miestar</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* --- BACKGROUND UTAMA: ORANYE COKLAT PEKAT NUANSA RESTO --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #b73e00; /* Warna Oranye Cokelat Pekat Nyala */
            color: #ffffff; /* Teks Utamanya jadi Putih biar kontras */
        }

        /* --- NAVBAR (Oranye Terang Konsisten) --- */
        nav {
            background-color: #d9531e;
            padding: 16px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0,0,0,0.25);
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

        /* --- MAIN CONTENT --- */
        main {
            padding: 50px 7%;
            min-height: 70vh;
            max-width: 1100px;
            margin: 0 auto;
        }

        .services-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 15px;
        }

        .services-header img {
            height: 55px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        h1 {
            color: #ffffff; /* Judul Putih biar kebaca di background gelap */
            font-size: 32px;
            font-weight: 900;
        }

        .subtitle {
            color: #fff0e6;
            margin-bottom: 40px;
            font-size: 15px;
            line-height: 1.6;
            font-weight: bold; /* Teks deskripsi tebal */
        }

        /* --- SERVICE CARDS (GRADASI COKLAT GELAP KE ORANYE GELAP) --- */
        .services-container {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .service-card {
            background: linear-gradient(135deg, #2d1e18, #3e2312); /* Gradasi Cokelat Tua */
            color: #fff0e6;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            border-left: 8px solid #d9531e;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(255, 209, 169, 0.1);
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(217, 83, 30, 0.4);
        }

        .service-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }

        .service-icon {
            background-color: #d9531e;
            color: white;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .service-card h2 {
            font-size: 22px;
            font-weight: 900;
            color: #ffffff;
        }

        .service-badge {
            display: inline-block;
            background-color: rgba(217, 83, 30, 0.5);
            color: #ffd1a9;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 209, 169, 0.3);
        }

        .service-card p {
            font-size: 15px;
            line-height: 1.6;
            color: #f7e9df;
            font-weight: bold; /* Teks isi kotak dijamin tebal */
        }

        /* --- FOOTER (Cokelat Paling Gelap) --- */
        footer {
            background-color: #1a110d;
            color: #f0e6df;
            text-align: center;
            padding: 25px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 60px;
            border-top: 2px solid #3e2312;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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

    <!-- MAIN CONTENT -->
    <main>
        <div class="services-header">
            <img src="{{ asset('images/logo.png') }}" alt="Logo PT Miestar">
            <h1>Layanan PT Miestar</h1>
        </div>

        <p class="subtitle">
            Berikut informasi umum mengenai layanan dan pilar operasional perusahaan kami.
        </p>

        <div class="services-container">
            <!-- Kotak 1 -->
            <div class="service-card">
                <div class="service-card-header">
                    <div class="service-icon">🍜</div>
                    <h2>Layanan Operasional F&B</h2>
                </div>
                <div class="service-badge">Fokus pada kualitas operasional</div>
                <p>Memastikan kegiatan operasional makanan dan minuman berjalan efektif dengan mengutamakan kualitas produk, kebersihan, dan standar pelayanan.</p>
            </div>

            <!-- Kotak 2 -->
            <div class="service-card">
                <div class="service-card-header">
                    <div class="service-icon">💻</div>
                    <h2>Solusi Teknologi & Manajemen</h2>
                </div>
                <div class="service-badge">Fokus pada efisiensi kerja</div>
                <p>Mendukung pengelolaan bisnis F&B melalui pemanfaatan teknologi, sistem pemesanan, pencatatan transaksi, dan pengelolaan operasional yang terintegrasi.</p>
            </div>

            <!-- Kotak 3 -->
            <div class="service-card">
                <div class="service-card-header">
                    <div class="service-icon">⭐</div>
                    <h2>Pelayanan & Kepuasan Pelanggan</h2>
                </div>
                <div class="service-badge">Fokus pada pengalaman pelanggan</div>
                <p>Memberikan pelayanan yang ramah, responsif, dan profesional untuk menciptakan pengalaman pelanggan yang nyaman serta membangun hubungan jangka panjang.</p>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 PT Miestar. All Rights Reserved.
    </footer>

</body>
</html>