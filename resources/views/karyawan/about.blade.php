<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | {{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}</title>

    <style>
        /* --- STICKY FOOTER CONFIGURATION --- */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #b73e00, #3e2312);
            background-attachment: fixed;
            color: #ffffff;
            
            /* Flexbox agar footer selalu berada di paling bawah */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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

        /* --- MAIN CONTENT --- */
        main {
            flex: 1; /* Mengisi sisa ruang kosong halaman */
            padding: 50px 7%;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
        }

        .page-header img {
            height: 55px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        h1 {
            color: #ffffff;
            font-size: 32px;
            font-weight: 900;
        }

        /* KARTU TENTANG PERUSAHAAN UTAMA */
        .content-card {
            background: linear-gradient(135deg, #2d1e18, #3e2312);
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.45);
            border: 1px solid rgba(255, 209, 169, 0.2);
            border-top: 6px solid #d9531e;
            line-height: 1.8;
            font-size: 16px;
            color: #f7e9df;
            margin-bottom: 30px;
        }

        .content-card h2 {
            color: #ffd1a9;
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 22px;
            font-weight: 800;
        }

        /* --- CONTAINER GRID UNTUK VISI & MISI TERPISAH --- */
        .visi-misi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        /* KARTU GRADASI VISI & MISI */
        .vm-card {
            background: linear-gradient(135deg, #2d1e18, #3e2312);
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.45);
            border: 1px solid rgba(255, 209, 169, 0.2);
            border-top: 6px solid #d9531e;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .vm-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px rgba(217, 83, 30, 0.35);
        }

        .vm-card h2 {
            color: #ffd1a9;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vm-card p, .vm-card ul {
            color: #f7e9df;
            font-size: 15px;
            line-height: 1.8;
            margin: 0;
        }

        .vm-card ul {
            padding-left: 20px;
        }

        .vm-card li {
            margin-bottom: 8px;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #1a110d;
            color: #f0e6df;
            text-align: center;
            padding: 25px;
            font-size: 14px;
            font-weight: 700;
            border-top: 2px solid #3e2312;
            margin-top: auto; /* Memaksa footer menempel paling bawah */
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

    @php
        $p = $profil ?? \App\Http\Controllers\AdminController::getProfilData();
        $misiLines = array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $p['misi'] ?? '')));
    @endphp

    <!-- NAVBAR -->
    <nav>
        <a href="{{ route('home') }}" class="nav-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $p['nama_perusahaan'] ?? 'PT Miestar' }}">
            <strong>{{ strtoupper($p['nama_perusahaan'] ?? 'PT MIESTAR') }}</strong>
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
        <div class="page-header">
            <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $p['nama_perusahaan'] ?? 'PT Miestar' }}">
            <h1>Tentang {{ $p['nama_perusahaan'] ?? 'PT Miestar' }}</h1>
        </div>

        <!-- TENTANG PERUSAHAAN -->
        <div class="content-card">
            <h2>Tentang Perusahaan</h2>
            @if(!empty($p['tagline']))
                <p style="color: #ffd1a9; font-weight: 700; margin-bottom: 10px;">{{ $p['tagline'] }}</p>
            @endif
            <p>{{ $p['deskripsi_singkat'] ?? 'PT Miestar adalah perusahaan kuliner terdepan yang berfokus pada penyajian hidangan mie berkualitas tinggi dengan cita rasa khas. Kami berkomitmen untuk menyajikan produk olahan mie terbaik dan memberikan pelayanan luar biasa bagi setiap pelanggan.' }}</p>
            @if(!empty($p['alamat']))
                <p style="margin-top: 12px; margin-bottom: 0; font-size: 14px; opacity: 0.9;"><strong>Lokasi / Alamat:</strong> {{ $p['alamat'] }}</p>
            @endif
        </div>

        <!-- VISI & MISI DIPISAH MENJADI 2 KARTU BERGRADASI -->
        <div class="visi-misi-grid">
            <div class="vm-card">
                <h2>🎯 Visi Perusahaan</h2>
                <p>{{ $p['visi'] ?? 'Menjadi jaringan kuliner mie pilihan utama di Indonesia yang dikenal lewat inovasi rasa, kebersihan, serta pelayanan ramah dan profesional di setiap cabang.' }}</p>
            </div>

            <div class="vm-card">
                <h2>🚀 Misi Perusahaan</h2>
                <ul>
                    @forelse($misiLines as $line)
                        <li>{{ $line }}</li>
                    @empty
                        <li>Menghadirkan inovasi varian mie khas bergizi tinggi.</li>
                        <li>Menjaga standar kualitas bahan baku dan higienitas dapur.</li>
                        <li>Memberikan pelayanan yang cepat, tepat, dan memuaskan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 {{ $p['nama_perusahaan'] ?? 'PT Miestar' }}. All Rights Reserved.
    </footer>

</body>
</html>