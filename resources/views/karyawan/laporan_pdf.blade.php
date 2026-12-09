<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan PDF | {{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 12px 16px;
            color: #1f2937;
            font-size: 11px;
        }
        .toolbar-pdf {
            max-width: 820px;
            margin: 0 auto 16px auto;
            background: #1f2937;
            color: #ffffff;
            padding: 12px 18px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-action {
            border: none;
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-save-pdf {
            background-color: #d9531e;
            color: #ffffff;
        }
        .btn-back-dash {
            background-color: #374151;
            color: #ffffff;
        }
        .pdf-page {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            padding: 16px 20px;
            border-radius: 4px;
        }
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #d9531e;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid #d9531e;
            margin-bottom: 16px;
        }
        .header-table td {
            border: none;
            padding: 0 0 12px 0;
            vertical-align: middle;
        }
        .brand-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .brand-box img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }
        .brand-box h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #111827;
        }
        .brand-box p {
            margin: 2px 0 0 0;
            font-size: 10.5px;
            color: #6b7280;
        }
        .meta-box {
            text-align: right;
            font-size: 10.5px;
            color: #4b5563;
            line-height: 1.5;
        }
        .section-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #b73e00;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 18px 0 8px 0;
            border-left: 4px solid #d9531e;
            padding-left: 8px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }
        .summary-item {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 10px 12px;
            background: #f9fafb;
        }
        .summary-item .label {
            font-size: 9.5px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 700;
        }
        .summary-item .value {
            font-size: 16px;
            font-weight: 800;
            color: #111827;
            margin-top: 4px;
        }
        .profil-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 12px 14px;
            background: #fcfcfd;
            font-size: 11px;
            line-height: 1.55;
        }
        .profil-box p {
            margin: 0 0 6px 0;
        }
        .profil-box p:last-child {
            margin-bottom: 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 10.5px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #d1d5db;
            padding: 7px 9px;
            text-align: left;
            vertical-align: top;
        }
        table.data-table th {
            background-color: #f3f4f6;
            font-weight: 700;
            color: #111827;
        }
        .report-footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #6b7280;
        }

        @page {
            size: A4 portrait;
            margin: 14mm;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar-pdf {
                display: none !important;
            }
            .pdf-page {
                max-width: 100%;
                width: 100%;
                box-shadow: none;
                border-radius: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar-pdf">
        <div style="font-size: 13px; font-weight: 700;">
            Pratinjau Laporan PDF — {{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="button" onclick="window.print()" class="btn-action btn-save-pdf">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn-action btn-back-dash">
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="pdf-page">
        <table class="header-table">
            <tr>
                <td>
                    <div class="brand-box">
                        <img src="{{ public_path('images/logo.png') }}" alt="Logo PT Miestar" onerror="this.style.display='none'">
                        <div>
                            <h1>{{ strtoupper($profil['nama_perusahaan'] ?? 'PT MIESTAR') }}</h1>
                            <p>Laporan Resmi Data Perusahaan, Karyawan &amp; Menu</p>
                        </div>
                    </div>
                </td>
                <td class="meta-box">
                    <div><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                    <div><strong>Status:</strong> Dokumen Laporan Admin</div>
                </td>
            </tr>
        </table>

        <table class="summary-table">
            <tr>
                <td style="width: 33.33%; padding: 0;">
                    <div class="summary-item">
                        <div class="label">Total Karyawan</div>
                        <div class="value">{{ $totalKaryawan }}</div>
                    </div>
                </td>
                <td style="width: 33.33%; padding: 0;">
                    <div class="summary-item">
                        <div class="label">Total Menu</div>
                        <div class="value">{{ $totalMenu }}</div>
                    </div>
                </td>
                <td style="width: 33.33%; padding: 0;">
                    <div class="summary-item">
                        <div class="label">Total Produk</div>
                        <div class="value">{{ $totalProduk }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-title">1. Profil Perusahaan</div>
        <div class="profil-box">
            <p><strong>Nama Perusahaan:</strong> {{ $profil['nama_perusahaan'] ?? 'PT Miestar' }}</p>
            <p><strong>Tagline:</strong> {{ $profil['tagline'] ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $profil['alamat'] ?? '-' }}</p>
            <p><strong>Visi:</strong> {{ $profil['visi'] ?? '-' }}</p>
            <p><strong>Misi:</strong><br>{!! nl2br(e($profil['misi'] ?? '-')) !!}</p>
        </div>

        <div class="section-title">2. Data Karyawan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Email</th>
                    <th>Telepon</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawans as $i => $k)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $k->nama }}</td>
                        <td>{{ $k->jabatan }}</td>
                        <td>{{ $k->departemen ?? 'Operasional' }}</td>
                        <td>{{ $k->email ?? '-' }}</td>
                        <td>{{ $k->telepon ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #6b7280;">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="section-title">3. Data Menu</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $i => $m)
                    @php
                        $menuTitle = $m->nama_menu ?? $m->nama ?? $m->name ?? $m->judul ?? '-';
                        $menuHarga = $m->harga ?? $m->price ?? 0;
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $menuTitle }}</td>
                        <td>{{ $m->kategori ?? '-' }}</td>
                        <td>Rp {{ number_format((float) $menuHarga, 0, ',', '.') }}</td>
                        <td>{{ $m->deskripsi ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #6b7280;">Belum ada data menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="report-footer">
            <span>{{ $profil['nama_perusahaan'] ?? 'PT Miestar' }} — Panel Admin</span>
            <span>Dicetak otomatis oleh sistem</span>
        </div>
    </div>

</body>
</html>