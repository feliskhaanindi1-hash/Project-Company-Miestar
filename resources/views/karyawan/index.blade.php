<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT MIESTAR - Data Karyawan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #a04918;
            color: #ffffff;
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* NAVBAR PERSIS PLEK KETIPLEK DENGAN HALAMAN MENU */
        nav.custom-nav {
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
            color: #ffffff;
        }

        .nav-brand img {
            height: 45px;
            width: auto;
            object-fit: contain;
        }

        .nav-brand strong {
            color: #ffffff;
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
            color: #ffffff;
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

        @media (max-width: 768px) {
            nav.custom-nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        /* CARD KARYAWAN BERGRADASI COKLAT TUA */
        .card-custom {
            background: linear-gradient(180deg, #4d230e 0%, #301407 100%);
            border: 1px solid #5e2c13;
            border-radius: 12px;
            overflow: hidden;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
            transition: transform 0.2s ease-in-out;
        }
        .card-custom:hover {
            transform: translateY(-4px);
        }
        .card-img-top {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .badge-custom {
            background-color: #8c3b10;
            color: #ffffff;
            font-size: 0.8rem;
            padding: 5px 12px;
            border-radius: 6px;
            display: inline-block;
        }

        /* CONTAINER SLIDE PAGINATION STYLE MENU */
        .menu-pagination-container {
            background-color: #3d1a0b;
            border: 1px solid #57250e;
            border-radius: 12px;
            padding: 16px 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
        }

        .menu-pagination-list {
            display: flex;
            gap: 10px;
            align-items: center;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
            justify-content: center;
        }

        .menu-pagination-list .page-item .page-link {
            background-color: #261006;
            color: #d1d1d1;
            border: 1px solid #57250e;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .menu-pagination-list .page-item .page-link:hover {
            background-color: #57250e;
            color: #ffffff;
        }

        .menu-pagination-list .page-item.active .page-link {
            background-color: #e25c1d !important;
            border-color: #ff7733 !important;
            color: #ffffff !important;
            box-shadow: 0 0 8px rgba(226, 92, 29, 0.5);
        }

        .menu-pagination-list .page-item.disabled .page-link {
            background-color: #1a0a04;
            color: #665248;
            border-color: #33170a;
            cursor: not-allowed;
        }

        /* FOOTER */
        footer {
            background-color: #2b1206;
            color: #cccccc;
            text-align: center;
            padding: 15px 0;
            font-size: 0.85rem;
            margin-top: auto;
        }
    </style>
</head>
<body>

    <!-- NAVBAR IDENTIK HALAMAN MENU -->
    <nav class="custom-nav">
        <a href="{{ route('home') }}" class="nav-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo PT Miestar" onerror="this.style.display='none'"> 
            <strong>PT MIESTAR</strong>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('karyawan.index') }}" class="active">Data Karyawan</a>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-admin">Admin</a>
    </nav>

    <!-- CONTENT CONTAINER -->
    <div class="container py-4 flex-grow-1">
        <!-- HEADER SECTION -->
        <div class="mb-4">
            <h3 class="fw-bold d-flex align-items-center gap-2 text-white">
                <span>📋</span> Daftar Karyawan PT Miestar
            </h3>
            <p class="text-light opacity-75 small m-0">Informasi karyawan, jabatan, departemen, dan kontak tim operasional. Total data: {{ $karyawans->total() }}</p>
        </div>

        <!-- GRID KARYAWAN -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($karyawans as $karyawan)
                <div class="col">
                    <div class="card card-custom h-100">
                        <img src="{{ asset('images/' . $karyawan->foto) }}" 
                             class="card-img-top" 
                             alt="{{ $karyawan->nama }}"
                             onerror="this.onerror=null; this.src='{{ asset($karyawan->foto) }}';">
                        <div class="card-body p-3">
                            <h5 class="card-title fw-bold mb-2">{{ $karyawan->nama }}</h5>
                            <div class="mb-3">
                                <span class="badge badge-custom">{{ $karyawan->jabatan }}</span>
                            </div>
                            <p class="card-text small mb-1 opacity-90"><strong>Departemen:</strong> {{ $karyawan->departemen ?? 'Operasional' }}</p>
                            <p class="card-text small mb-1 opacity-90"><strong>Email:</strong> {{ $karyawan->email }}</p>
                            <p class="card-text small mb-0 opacity-90"><strong>Telepon:</strong> {{ $karyawan->telepon ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-light">Belum ada data karyawan.</p>
                </div>
            @endforelse
        </div>

        <!-- PAGINATION STYLE MENU (< Previous, Slide 1, Slide 2, Next >) -->
        <div class="menu-pagination-container my-5">
            <ul class="menu-pagination-list">
                {{-- Tombol Previous --}}
                @if ($karyawans->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">&lt; Previous</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $karyawans->previousPageUrl() }}">&lt; Previous</a></li>
                @endif

                {{-- Tombol Slide 1, Slide 2, dst --}}
                @foreach ($karyawans->getUrlRange(1, $karyawans->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $karyawans->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">Slide {{ $page }}</a>
                    </li>
                @endforeach

                {{-- Tombol Next --}}
                @if ($karyawans->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $karyawans->nextPageUrl() }}">Next &gt;</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next &gt;</span></li>
                @endif
            </ul>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            © 2026 PT Miestar. All Rights Reserved.
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>