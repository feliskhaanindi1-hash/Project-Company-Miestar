<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | PT Miestar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .topbar {
            background-color: #1f2937;
            color: #ffffff;
            padding: 12px 24px;
        }
        .sidebar {
            width: 240px;
            min-height: calc(100vh - 56px);
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
        }
        .sidebar .nav-link {
            color: #4b5563;
            padding: 11px 18px;
            border-radius: 8px;
            margin: 4px 12px;
            font-weight: 500;
            cursor: pointer;
        }
        .sidebar .nav-link.active {
            background-color: #fef2f2;
            color: #dc2626;
            font-weight: 700;
        }
        .sidebar .nav-link:hover {
            background-color: #f3f4f6;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            border-left: 4px solid #dc2626;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .section-panel {
            display: none;
        }
        .section-panel.active {
            display: block;
        }
        .thumb-img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        @media print {
            .topbar, .sidebar, .no-print {
                display: none !important;
            }
            .section-panel {
                display: block !important;
                margin-bottom: 24px;
            }
            body {
                background-color: #ffffff;
            }
            .table-card, .stat-card {
                box-shadow: none;
                border: 1px solid #d1d5db;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }
        }
    </style>
</head>
<body>

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="fw-bold">
            PT MIESTAR <span class="text-secondary fw-normal">/ ADMIN</span>
        </div>
        <div class="d-flex align-items-center gap-3 no-print">
            <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="btn btn-warning btn-sm fw-bold text-dark">
                Cetak Laporan PDF
            </a>
            <span class="small text-light">{{ session('admin_user.nama') ?? 'Admin' }}</span>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Kembali</a>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm fw-bold">Logout</button>
            </form>
        </div>
    </div>

    <div class="d-flex flex-column flex-md-row">
        <!-- SIDEBAR -->
        <div class="sidebar py-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent active" data-section="dashboard">
                        Dashboard
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent" data-section="profil">
                        Profil Perusahaan
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent" data-section="karyawan">
                        Data Karyawan
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent" data-section="menu">
                        Data Menu
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent" data-section="admin">
                        Data Admin
                    </button>
                </li>

                <li class="nav-item mt-2 pt-2 border-top">
                    <div class="px-4 py-1 text-uppercase text-muted fw-bold" style="font-size: 0.72rem;">Halaman Website</div>
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                    <a class="nav-link" href="{{ route('about') }}">About Us</a>
                    <a class="nav-link" href="{{ route('services') }}">Services</a>
                    <a class="nav-link" href="{{ route('menu') }}">Menu</a>
                    <a class="nav-link" href="{{ route('karyawan.index') }}">Data Karyawan</a>
                </li>

                <li class="nav-item mt-3 pt-3 border-top no-print">
                    <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="nav-link w-100 text-start text-dark fw-semibold">
                        Cetak Laporan PDF
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent text-danger fw-bold">
                            Logout
                        </button>
                    </form>
                    <a class="nav-link text-primary" href="{{ route('home') }}">Lihat Website ↗</a>
                </li>
            </ul>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="flex-grow-1 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-success-subtle" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @else
                <div class="alert alert-success border-success-subtle" role="alert">
                    Berhasil masuk ke panel admin.
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- PANEL DASHBOARD -->
            <div class="section-panel active" id="panel-dashboard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <div class="text-danger small fw-bold text-uppercase">Panel Pengelolaan</div>
                        <h2 class="fw-bold mb-0">Dashboard</h2>
                    </div>
                    <div class="no-print">
                        <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-semibold">
                            Cetak Laporan PDF
                        </a>
                    </div>
                </div>

                <!-- STAT CARDS -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="text-muted small">Total Karyawan</div>
                            <div class="fs-2 fw-bold my-1">{{ $totalKaryawan }}</div>
                            <a href="{{ route('karyawan.index') }}" class="text-danger small text-decoration-none">Lihat data →</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="text-muted small">Total Menu</div>
                            <div class="fs-2 fw-bold my-1">{{ $totalMenu }}</div>
                            <a href="{{ route('menu') }}" class="text-danger small text-decoration-none">Lihat data →</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="text-muted small">Total Produk</div>
                            <div class="fs-2 fw-bold my-1">{{ $totalProduk }}</div>
                            <a href="{{ route('home') }}" class="text-danger small text-decoration-none">Lihat website →</a>
                        </div>
                    </div>
                </div>

                <!-- RINGKASAN PROFIL PERUSAHAAN -->
                <div class="table-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0">Profil Perusahaan</h5>
                        <button type="button" class="btn btn-danger btn-sm no-print" onclick="switchSection('profil')">
                            Kelola Profil
                        </button>
                    </div>
                    <p class="mb-1"><strong>Nama Perusahaan:</strong> {{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}</p>
                    <p class="mb-1"><strong>Tagline:</strong> {{ $profil['tagline'] ?? '-' }}</p>
                    <p class="mb-1"><strong>Alamat:</strong> {{ $profil['alamat'] ?? '-' }}</p>
                    <p class="mb-0"><strong>Visi:</strong> {{ $profil['visi'] ?? '-' }}</p>
                </div>

                <!-- TABEL DATA KARYAWAN TERBARU -->
                <div class="table-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Data Karyawan Terbaru</h5>
                        <a href="{{ route('karyawan.index') }}" class="btn btn-danger btn-sm">Lihat Semua</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Departemen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($karyawans as $index => $k)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $k->nama }}</td>
                                        <td>{{ $k->jabatan }}</td>
                                        <td>{{ $k->departemen ?? 'Operasional' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada data karyawan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TABEL DATA MENU TERBARU -->
                <div class="table-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Data Menu Terbaru</h5>
                        <button type="button" class="btn btn-danger btn-sm no-print" onclick="switchSection('menu')">
                            Kelola Menu
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus ?? collect() as $index => $m)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $m->nama_menu ?? $m->nama ?? $m->name ?? '-' }}</td>
                                        <td>{{ $m->kategori ?? '-' }}</td>
                                        <td>Rp {{ number_format((float) ($m->harga ?? $m->price ?? 0), 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada data menu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PANEL PROFIL PERUSAHAAN -->
            <div class="section-panel" id="panel-profil">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <div class="text-danger small fw-bold text-uppercase">Pengaturan Perusahaan</div>
                        <h2 class="fw-bold mb-0">Profil Perusahaan</h2>
                    </div>
                    <div class="d-flex gap-2 no-print">
                        <a href="{{ route('about') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Lihat About Us</a>
                        <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalProfil">
                            Edit Profil Perusahaan
                        </button>
                    </div>
                </div>

                <div class="table-card">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th style="width: 220px;" class="table-light">Nama Perusahaan</th>
                            <td>{{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}</td>
                        </tr>
                        <tr>
                            <th class="table-light">Tagline</th>
                            <td>{{ $profil['tagline'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="table-light">Deskripsi Singkat</th>
                            <td>{{ $profil['deskripsi_singkat'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="table-light">Alamat</th>
                            <td>{{ $profil['alamat'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="table-light">Visi</th>
                            <td style="white-space: pre-line;">{{ $profil['visi'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="table-light">Misi</th>
                            <td style="white-space: pre-line;">{{ $profil['misi'] ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- PANEL DATA KARYAWAN (CRUD) -->
            <div class="section-panel" id="panel-karyawan">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <div class="text-danger small fw-bold text-uppercase">Manajemen SDM</div>
                        <h2 class="fw-bold mb-0">Data Karyawan</h2>
                    </div>
                    <div class="d-flex gap-2 no-print">
                        <button type="button" class="btn btn-danger btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahKaryawan">
                            + Tambah Karyawan
                        </button>
                        <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-semibold">
                            Cetak PDF
                        </a>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Departemen</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th class="no-print" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($karyawans as $index => $k)
                                    @php $fotoK = $k->foto ?? $k->gambar ?? null; @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($fotoK)
                                                <img src="{{ asset('images/' . $fotoK) }}" alt="{{ $k->nama }}" class="thumb-img" onerror="this.style.display='none'">
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $k->nama }}</td>
                                        <td>{{ $k->jabatan }}</td>
                                        <td>{{ $k->departemen ?? 'Operasional' }}</td>
                                        <td>{{ $k->email ?? '-' }}</td>
                                        <td>{{ $k->telepon ?? '-' }}</td>
                                        <td class="no-print">
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm text-dark fw-semibold"
                                                onclick="openEditKaryawan(this)"
                                                data-id="{{ $k->id }}"
                                                data-nama="{{ $k->nama }}"
                                                data-jabatan="{{ $k->jabatan }}"
                                                data-departemen="{{ $k->departemen }}"
                                                data-email="{{ $k->email }}"
                                                data-telepon="{{ $k->telepon }}"
                                            >
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.karyawan.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">Belum ada data karyawan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PANEL DATA MENU (CRUD) -->
            <div class="section-panel" id="panel-menu">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <div class="text-danger small fw-bold text-uppercase">Manajemen Katalog</div>
                        <h2 class="fw-bold mb-0">Data Menu</h2>
                    </div>
                    <div class="d-flex gap-2 no-print">
                        <button type="button" class="btn btn-danger btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
                            + Tambah Menu
                        </button>
                        <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-semibold">
                            Cetak PDF
                        </a>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Deskripsi</th>
                                    <th class="no-print" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus ?? collect() as $index => $m)
                                    @php
                                        $menuTitle = $m->nama_menu ?? $m->nama ?? $m->name ?? $m->judul ?? '-';
                                        $menuHarga = $m->harga ?? $m->price ?? 0;
                                        $fotoM = $m->foto ?? $m->gambar ?? $m->image ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($fotoM)
                                                <img src="{{ asset('images/' . $fotoM) }}" alt="{{ $menuTitle }}" class="thumb-img" onerror="this.style.display='none'">
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $menuTitle }}</td>
                                        <td>{{ $m->kategori ?? '-' }}</td>
                                        <td>Rp {{ number_format((float) $menuHarga, 0, ',', '.') }}</td>
                                        <td>{{ $m->deskripsi ?? '-' }}</td>
                                        <td class="no-print">
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm text-dark fw-semibold"
                                                onclick="openEditMenu(this)"
                                                data-id="{{ $m->id }}"
                                                data-nama_menu="{{ $menuTitle }}"
                                                data-kategori="{{ $m->kategori }}"
                                                data-harga="{{ $menuHarga }}"
                                                data-deskripsi="{{ $m->deskripsi }}"
                                            >
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.menu.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PANEL DATA ADMIN (CRUD) -->
            <div class="section-panel" id="panel-admin">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <div class="text-danger small fw-bold text-uppercase">Akses &amp; Akun Login</div>
                        <h2 class="fw-bold mb-0">Data Admin</h2>
                    </div>
                    <div class="d-flex gap-2 no-print">
                        <button type="button" class="btn btn-danger btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
                            + Tambah Admin
                        </button>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email Login</th>
                                    <th>Password</th>
                                    <th>Role</th>
                                    <th class="no-print" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins ?? [] as $index => $adm)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ $adm['nama'] ?? '-' }}</td>
                                        <td>{{ $adm['email'] ?? '-' }}</td>
                                        <td class="text-muted">••••••••</td>
                                        <td><span class="badge bg-secondary">{{ $adm['role'] ?? 'Admin' }}</span></td>
                                        <td class="no-print">
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm text-dark fw-semibold"
                                                onclick="openEditAdmin(this)"
                                                data-id="{{ $adm['id'] ?? '' }}"
                                                data-nama="{{ $adm['nama'] ?? '' }}"
                                                data-email="{{ $adm['email'] ?? '' }}"
                                                data-role="{{ $adm['role'] ?? 'Admin' }}"
                                            >
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.data.destroy', $adm['id'] ?? 0) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data admin ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data admin.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT PROFIL PERUSAHAAN -->
    <div class="modal fade" id="modalProfil" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.profil.update') }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Profil Perusahaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Perusahaan</label>
                        <input type="text" name="nama_perusahaan" class="form-control" value="{{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tagline</label>
                        <input type="text" name="tagline" class="form-control" value="{{ $profil['tagline'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi_singkat" rows="2" class="form-control">{{ $profil['deskripsi_singkat'] ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ $profil['alamat'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Visi</label>
                        <textarea name="visi" rows="2" class="form-control">{{ $profil['visi'] ?? '' }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Misi</label>
                        <textarea name="misi" rows="3" class="form-control">{{ $profil['misi'] ?? '' }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH KARYAWAN -->
    <div class="modal fade" id="modalTambahKaryawan" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.karyawan.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Departemen</label>
                        <input type="text" name="departemen" class="form-control" placeholder="Contoh: Operasional">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="telepon" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Foto (Buka File Explorer)</label>
                        <input type="file" name="foto_file" accept="image/*" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT KARYAWAN -->
    <div class="modal fade" id="modalEditKaryawan" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditKaryawan" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" id="edit_k_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jabatan</label>
                        <input type="text" name="jabatan" id="edit_k_jabatan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Departemen</label>
                        <input type="text" name="departemen" id="edit_k_departemen" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="edit_k_email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="telepon" id="edit_k_telepon" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Ganti Foto (Buka File Explorer)</label>
                        <input type="file" name="foto_file" accept="image/*" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH MENU -->
    <div class="modal fade" id="modalTambahMenu" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Makanan Berat / Minuman / Snack">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Foto (Buka File Explorer)</label>
                        <input type="file" name="foto_file" accept="image/*" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MENU -->
    <div class="modal fade" id="modalEditMenu" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditMenu" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text" name="nama_menu" id="edit_m_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="kategori" id="edit_m_kategori" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" id="edit_m_harga" class="form-control" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_m_deskripsi" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Ganti Foto (Buka File Explorer)</label>
                        <input type="file" name="foto_file" accept="image/*" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH ADMIN -->
    <div class="modal fade" id="modalTambahAdmin" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.data.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" minlength="4" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" name="role" class="form-control" value="Admin" placeholder="Super Admin / Admin">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT ADMIN -->
    <div class="modal fade" id="modalEditAdmin" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditAdmin" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" id="edit_a_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Login</label>
                        <input type="email" name="email" id="edit_a_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi Baru <span class="text-muted fw-normal">(kosongkan jika tidak diganti)</span></label>
                        <input type="password" name="password" id="edit_a_password" class="form-control" minlength="4">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" name="role" id="edit_a_role" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function switchSection(sectionName) {
            document.querySelectorAll('.section-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            const targetPanel = document.getElementById('panel-' + sectionName);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }

            document.querySelectorAll('.sidebar .nav-link[data-section]').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.section === sectionName);
            });
        }

        document.querySelectorAll('.sidebar .nav-link[data-section]').forEach(btn => {
            btn.addEventListener('click', function () {
                switchSection(this.dataset.section);
            });
        });

        function openEditKaryawan(button) {
            const id = button.dataset.id;
            document.getElementById('formEditKaryawan').action = `/admin/karyawan/${id}`;
            document.getElementById('edit_k_nama').value = button.dataset.nama || '';
            document.getElementById('edit_k_jabatan').value = button.dataset.jabatan || '';
            document.getElementById('edit_k_departemen').value = button.dataset.departemen || '';
            document.getElementById('edit_k_email').value = button.dataset.email || '';
            document.getElementById('edit_k_telepon').value = button.dataset.telepon || '';
            new bootstrap.Modal(document.getElementById('modalEditKaryawan')).show();
        }

        function openEditMenu(button) {
            const id = button.dataset.id;
            document.getElementById('formEditMenu').action = `/admin/menu/${id}`;
            document.getElementById('edit_m_nama').value = button.dataset.nama_menu || '';
            document.getElementById('edit_m_kategori').value = button.dataset.kategori || '';
            document.getElementById('edit_m_harga').value = button.dataset.harga || 0;
            document.getElementById('edit_m_deskripsi').value = button.dataset.deskripsi || '';
            new bootstrap.Modal(document.getElementById('modalEditMenu')).show();
        }

        function openEditAdmin(button) {
            const id = button.dataset.id;
            document.getElementById('formEditAdmin').action = `/admin/data-admin/${id}`;
            document.getElementById('edit_a_nama').value = button.dataset.nama || '';
            document.getElementById('edit_a_email').value = button.dataset.email || '';
            document.getElementById('edit_a_password').value = '';
            document.getElementById('edit_a_role').value = button.dataset.role || 'Admin';
            new bootstrap.Modal(document.getElementById('modalEditAdmin')).show();
        }

        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab) {
            switchSection(activeTab);
        }
    </script>
</body>
</html>