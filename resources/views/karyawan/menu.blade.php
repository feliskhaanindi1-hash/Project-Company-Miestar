<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | PT Miestar</title>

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

        .nav-links a:hover, .nav-links a.active {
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
            flex: 1;
            padding: 40px 7%;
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
            height: 50px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        h1 {
            color: #ffffff;
            font-size: 28px;
            font-weight: 900;
            margin: 0;
        }

        /* --- MENU GRID (2 Kolom) --- */
        .menu-slide-page {
            display: none;
            grid-template-columns: repeat(2, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .menu-slide-page.active {
            display: grid;
        }

        .menu-card {
            background: linear-gradient(135deg, #2d1e18, #3e2312);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0,0,0,0.45);
            border: 1px solid rgba(255, 209, 169, 0.2);
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px rgba(217, 83, 30, 0.35);
        }

        .menu-img-container {
            height: 250px; 
            background-color: #1a110d;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffd1a9;
            font-weight: 700;
            font-size: 15px;
            border-bottom: 1px solid rgba(255, 209, 169, 0.1);
            position: relative;
        }

        .menu-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #d9531e;
            color: white;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 800;
            border-radius: 6px;
            text-transform: uppercase;
            z-index: 2;
        }

        .menu-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .menu-title {
            color: #ffd1a9;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .menu-desc {
            color: #f7e9df;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }

        .menu-price {
            color: #ffffff;
            font-size: 18px;
            font-weight: 900;
            background: rgba(217, 83, 30, 0.3);
            padding: 8px 14px;
            border-radius: 8px;
            width: fit-content;
        }

        /* --- SLIDE PAGINATION CONTAINER --- */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            background: rgba(26, 17, 13, 0.6);
            padding: 12px 20px;
            border-radius: 12px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
            border: 1px solid rgba(255, 209, 169, 0.15);
        }

        .page-btn {
            background: #3e2312;
            color: #ffd1a9;
            border: 1px solid rgba(255, 209, 169, 0.2);
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .page-btn:hover {
            background: #d9531e;
            color: white;
        }

        .page-btn.active {
            background: #d9531e;
            color: white;
            border-color: #ffd1a9;
        }

        .page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #1a110d;
            color: #f0e6df;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            font-weight: 700;
            border-top: 2px solid #3e2312;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .menu-slide-page {
                grid-template-columns: 1fr;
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
            <a href="{{ route('menu') }}" class="active">Menu</a>
            <a href="{{ route('karyawan.index') }}">Data Karyawan</a>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-admin">Admin</a>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        <div class="page-header">
            <img src="{{ asset('images/logo.png') }}" alt="Logo PT Miestar">
            <h1>Daftar Menu Andalan PT Miestar</h1>
        </div>

        <!-- SLIDE 1: Makanan Berat -->
        <div class="menu-slide-page active" id="slide-1">
            @forelse($makanan as $item)
            <div class="menu-card">
                <div class="menu-img-container">
                    <span class="menu-badge">{{ $item->kategori }}</span>
                    @if($item->foto)
                        <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->nama_menu }}" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;" onerror="this.style.display='none'">
                    @endif
                    <span>Foto {{ $item->nama_menu }}</span>
                </div>
                <div class="menu-content">
                    <div class="menu-title">{{ $item->nama_menu }}</div>
                    <div class="menu-desc">{{ $item->deskripsi }}</div>
                    <div class="menu-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                </div>
            </div>
            @empty
                <p style="color: #ffd1a9;">Belum ada data Makanan Berat.</p>
            @endforelse
        </div>

        <!-- SLIDE 2: Minuman -->
        <div class="menu-slide-page" id="slide-2">
            @forelse($minuman as $item)
            <div class="menu-card">
                <div class="menu-img-container">
                    <span class="menu-badge">{{ $item->kategori }}</span>
                    @if($item->foto)
                        <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->nama_menu }}" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;" onerror="this.style.display='none'">
                    @endif
                    <span>Foto {{ $item->nama_menu }}</span>
                </div>
                <div class="menu-content">
                    <div class="menu-title">{{ $item->nama_menu }}</div>
                    <div class="menu-desc">{{ $item->deskripsi }}</div>
                    <div class="menu-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                </div>
            </div>
            @empty
                <p style="color: #ffd1a9;">Belum ada data Minuman.</p>
            @endforelse
        </div>

        <!-- SLIDE 3: Snack -->
        <div class="menu-slide-page" id="slide-3">
            @forelse($snack as $item)
            <div class="menu-card">
                <div class="menu-img-container">
                    <span class="menu-badge">{{ $item->kategori }}</span>
                    @if($item->foto)
                        <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->nama_menu }}" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;" onerror="this.style.display='none'">
                    @endif
                    <span>Foto {{ $item->nama_menu }}</span>
                </div>
                <div class="menu-content">
                    <div class="menu-title">{{ $item->nama_menu }}</div>
                    <div class="menu-desc">{{ $item->deskripsi }}</div>
                    <div class="menu-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                </div>
            </div>
            @empty
                <p style="color: #ffd1a9;">Belum ada data Snack.</p>
            @endforelse
        </div>

        <!-- PAGINATION CONTROLS -->
        <div class="pagination-container">
            <button class="page-btn" id="prev-btn" onclick="changeSlide(-1)">&lt; Previous</button>
            <button class="page-btn active" onclick="setSlide(1)">Slide 1 (Makanan)</button>
            <button class="page-btn" onclick="setSlide(2)">Slide 2 (Minuman)</button>
            <button class="page-btn" onclick="setSlide(3)">Slide 3 (Snack)</button>
            <button class="page-btn" id="next-btn" onclick="changeSlide(1)">Next &gt;</button>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 PT Miestar. All Rights Reserved.
    </footer>

    <!-- JAVASCRIPT SISTEM SLIDE -->
    <script>
        let currentSlide = 1;
        const totalSlides = 3;

        function showSlide(slideNum) {
            for (let i = 1; i <= totalSlides; i++) {
                document.getElementById('slide-' + i).classList.remove('active');
            }

            document.getElementById('slide-' + slideNum).classList.add('active');

            const buttons = document.querySelectorAll('.pagination-container .page-btn');
            buttons.forEach((btn, index) => {
                if (index >= 1 && index <= totalSlides) {
                    if (index === slideNum) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                }
            });

            document.getElementById('prev-btn').disabled = (slideNum === 1);
            document.getElementById('next-btn').disabled = (slideNum === totalSlides);

            currentSlide = slideNum;
        }

        function setSlide(slideNum) {
            showSlide(slideNum);
        }

        function changeSlide(direction) {
            let newSlide = currentSlide + direction;
            if (newSlide >= 1 && newSlide <= totalSlides) {
                showSlide(newSlide);
            }
        }

        showSlide(1);
    </script>

</body>
</html>