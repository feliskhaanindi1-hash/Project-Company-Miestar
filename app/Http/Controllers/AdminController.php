<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Menu;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public static function defaultProfil(): array
    {
        return [
            'nama_perusahaan'   => 'PT Miestar',
            'tagline'           => 'Hidangan mie berkualitas tinggi dengan cita rasa khas',
            'deskripsi_singkat' => 'PT Miestar menghadirkan sajian mie pilihan dengan racikan bumbu khas, bahan baku segar, dan pelayanan yang ramah di setiap cabang.',
            'visi'              => 'Menjadi jaringan kuliner mie pilihan utama di Indonesia yang dikenal lewat inovasi rasa, kebersihan, serta pelayanan ramah dan profesional di setiap cabang.',
            'misi'              => "Menghadirkan inovasi varian mie khas bergizi tinggi.\nMenjaga standar kualitas bahan baku dan higienitas dapur.\nMemberikan pelayanan yang cepat, tepat, dan memuaskan.",
            'alamat'            => 'Jakarta, Indonesia',
        ];
    }

    public static function getProfilData(): array
    {
        $path = 'profil_perusahaan.json';
        if (Storage::exists($path)) {
            $decoded = json_decode(Storage::get($path), true);
            if (is_array($decoded)) {
                return array_merge(self::defaultProfil(), $decoded);
            }
        }
        return self::defaultProfil();
    }

    public static function defaultAdmins(): array
    {
        return [
            [
                'id'       => 1,
                'nama'     => 'Feliskha Dwi Anindi',
                'email'    => 'admin@miestar.com',
                'password' => Hash::make('admin123'),
                'role'     => 'Super Admin',
            ],
        ];
    }

    public static function getAdminsData(): array
    {
        $path = 'data_admin.json';
        if (Storage::exists($path)) {
            $decoded = json_decode(Storage::get($path), true);
            if (is_array($decoded) && count($decoded) > 0) {
                return $decoded;
            }
        }
        $defaults = self::defaultAdmins();
        Storage::put($path, json_encode($defaults, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $defaults;
    }

    private static function saveAdminsData(array $admins): void
    {
        Storage::put('data_admin.json', json_encode(array_values($admins), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function menuNameColumn(): string
    {
        if (Schema::hasColumn('menus', 'nama_menu')) {
            return 'nama_menu';
        }
        if (Schema::hasColumn('menus', 'nama')) {
            return 'nama';
        }
        if (Schema::hasColumn('menus', 'name')) {
            return 'name';
        }
        if (Schema::hasColumn('menus', 'judul')) {
            return 'judul';
        }
        return 'nama_menu';
    }

    private function uploadFoto(Request $request, string $prefix, ?string $oldFile = null): ?string
    {
        if ($request->hasFile('foto_file') && $request->file('foto_file')->isValid()) {
            $file = $request->file('foto_file');
            $targetDir = public_path('images');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $ext = $file->getClientOriginalExtension();
            $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $ext;
            $file->move($targetDir, $filename);

            if ($oldFile && file_exists($targetDir . DIRECTORY_SEPARATOR . $oldFile)) {
                @unlink($targetDir . DIRECTORY_SEPARATOR . $oldFile);
            }

            return $filename;
        }

        return $oldFile;
    }

    private function buildSafePayload(string $table, array $preferredValues, bool $isCreate = true): array
    {
        $columns = Schema::getColumnListing($table);
        $payload = [];

        foreach ($preferredValues as $col => $val) {
            if (in_array($col, $columns, true) && $val !== null) {
                $payload[$col] = $val;
            }
        }

        if ($isCreate) {
            $ignoreCols = ['id', 'created_at', 'updated_at', 'deleted_at'];
            $dbName = DB::connection()->getDatabaseName();

            $columnMeta = DB::select(
                "SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?",
                [$dbName, $table]
            );

            foreach ($columnMeta as $meta) {
                $colName = $meta->COLUMN_NAME;
                if (in_array($colName, $ignoreCols, true)) {
                    continue;
                }
                if (array_key_exists($colName, $payload)) {
                    continue;
                }
                if ($meta->IS_NULLABLE === 'NO' && $meta->COLUMN_DEFAULT === null) {
                    $type = strtolower($meta->DATA_TYPE);
                    if (in_array($type, ['int', 'integer', 'bigint', 'smallint', 'tinyint', 'mediumint', 'decimal', 'float', 'double'], true)) {
                        $payload[$colName] = 0;
                    } else {
                        $payload[$colName] = '';
                    }
                }
            }
        }

        return $payload;
    }

    public function showLogin()
    {
        $profil = self::getProfilData();
        return view('karyawan.login', compact('profil'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Cek dari Data Admin tersimpan
        $admins = self::getAdminsData();
        foreach ($admins as $adm) {
            if (strtolower($adm['email'] ?? '') === strtolower($credentials['email'])) {
                $storedPass = $adm['password'] ?? '';
                $valid = password_get_info($storedPass)['algo'] !== null
                    ? Hash::check($credentials['password'], $storedPass)
                    : hash_equals((string) $storedPass, (string) $credentials['password']);

                if ($valid) {
                    $request->session()->put('admin_logged_in', true);
                    $request->session()->put('admin_user', [
                        'id'    => $adm['id'] ?? 1,
                        'nama'  => $adm['nama'] ?? 'Admin',
                        'email' => $adm['email'],
                        'role'  => $adm['role'] ?? 'Admin',
                    ]);
                    $request->session()->regenerate();
                    return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, ' . ($adm['nama'] ?? 'Admin') . '.');
                }
            }
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin.');
        }

        if ($credentials['email'] === 'admin@miestar.com' && $credentials['password'] === 'admin123') {
            $request->session()->put('admin_logged_in', true);
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin.');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email atau kata sandi tidak sesuai.');
    }

    public function dashboard()
    {
        $totalKaryawan = Karyawan::count();
        $totalMenu     = Menu::count();
        $totalProduk   = class_exists(Produk::class) ? Produk::count() : 0;

        // Ambil data karyawan & menu terbaru untuk ditampilkan di dashboard
        $karyawans = Karyawan::latest()->get();
        $menus     = Menu::latest()->get();
        $profil    = self::getProfilData();
        $admins    = self::getAdminsData();

        return view('karyawan.dashboard', compact(
            'totalKaryawan',
            'totalMenu',
            'totalProduk',
            'karyawans',
            'menus',
            'profil',
            'admins'
        ));
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:120',
            'email'    => 'required|email|max:150',
            'password' => 'required|string|min:4|max:100',
            'role'     => 'nullable|string|max:60',
        ]);

        $admins = self::getAdminsData();
        foreach ($admins as $adm) {
            if (strtolower($adm['email'] ?? '') === strtolower($data['email'])) {
                return redirect()->route('admin.dashboard', ['tab' => 'admin'])
                    ->withInput()
                    ->with('error', 'Email admin sudah terdaftar.');
            }
        }

        $nextId = collect($admins)->max('id') ? ((int) collect($admins)->max('id') + 1) : 1;
        $admins[] = [
            'id'       => $nextId,
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'] ?: 'Admin',
        ];

        self::saveAdminsData($admins);

        return redirect()->route('admin.dashboard', ['tab' => 'admin'])
            ->with('success', 'Data admin berhasil ditambahkan.');
    }

    public function updateAdmin(Request $request, $id)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:120',
            'email'    => 'required|email|max:150',
            'password' => 'nullable|string|min:4|max:100',
            'role'     => 'nullable|string|max:60',
        ]);

        $admins = self::getAdminsData();
        foreach ($admins as $adm) {
            if ((int) ($adm['id'] ?? 0) !== (int) $id && strtolower($adm['email'] ?? '') === strtolower($data['email'])) {
                return redirect()->route('admin.dashboard', ['tab' => 'admin'])
                    ->withInput()
                    ->with('error', 'Email admin sudah digunakan akun lain.');
            }
        }

        $found = false;
        foreach ($admins as &$adm) {
            if ((int) ($adm['id'] ?? 0) === (int) $id) {
                $adm['nama']  = $data['nama'];
                $adm['email'] = $data['email'];
                $adm['role']  = $data['role'] ?: ($adm['role'] ?? 'Admin');
                if (!empty($data['password'])) {
                    $adm['password'] = Hash::make($data['password']);
                }
                $found = true;
                break;
            }
        }
        unset($adm);

        if (!$found) {
            return redirect()->route('admin.dashboard', ['tab' => 'admin'])
                ->with('error', 'Data admin tidak ditemukan.');
        }

        self::saveAdminsData($admins);

        return redirect()->route('admin.dashboard', ['tab' => 'admin'])
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroyAdmin($id)
    {
        $admins = self::getAdminsData();
        if (count($admins) <= 1) {
            return redirect()->route('admin.dashboard', ['tab' => 'admin'])
                ->with('error', 'Minimal harus ada 1 data admin yang aktif.');
        }

        $filtered = array_filter($admins, fn($adm) => (int) ($adm['id'] ?? 0) !== (int) $id);
        self::saveAdminsData($filtered);

        return redirect()->route('admin.dashboard', ['tab' => 'admin'])
            ->with('success', 'Data admin berhasil dihapus.');
    }

    public function laporanPdf()
    {
        $totalKaryawan = Karyawan::count();
        $totalMenu     = Menu::count();
        $totalProduk   = class_exists(Produk::class) ? Produk::count() : 0;

        $karyawans = Karyawan::orderBy('id')->get();
        $menus     = Menu::orderBy('id')->get();
        $profil    = self::getProfilData();

        $namaFile = 'Laporan-' . preg_replace('/[^A-Za-z0-9\-]/', '-', $profil['nama_perusahaan'] ?? 'PT-Miestar') . '-' . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('karyawan.laporan_pdf', compact(
            'totalKaryawan',
            'totalMenu',
            'totalProduk',
            'karyawans',
            'menus',
            'profil'
        ))->setPaper('a4', 'portrait');

        return $pdf->download($namaFile);
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan'   => 'required|string|max:150',
            'tagline'           => 'nullable|string|max:255',
            'deskripsi_singkat' => 'nullable|string',
            'visi'              => 'nullable|string',
            'misi'              => 'nullable|string',
            'alamat'            => 'nullable|string|max:255',
        ]);

        Storage::put('profil_perusahaan.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return redirect()->route('admin.dashboard', ['tab' => 'profil'])
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function storeKaryawan(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:150',
            'jabatan'    => 'required|string|max:100',
            'departemen' => 'nullable|string|max:100',
            'email'      => 'nullable|string|max:150',
            'telepon'    => 'nullable|string|max:50',
            'foto_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $foto = $this->uploadFoto($request, 'karyawan', null);
            $table = (new Karyawan())->getTable();

            $payload = $this->buildSafePayload($table, [
                'nama'       => $request->nama,
                'jabatan'    => $request->jabatan,
                'departemen' => $request->departemen ?: 'Operasional',
                'email'      => $request->email ?: '-',
                'telepon'    => $request->telepon ?: '-',
                'foto'       => $foto ?? '',
                'gambar'     => $foto ?? '',
            ], true);

            Karyawan::unguarded(function () use ($payload) {
                Karyawan::create($payload);
            });

            return redirect()->route('admin.dashboard', ['tab' => 'karyawan'])
                ->with('success', 'Data karyawan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.dashboard', ['tab' => 'karyawan'])
                ->withInput()
                ->with('error', 'Gagal menambah karyawan: ' . $e->getMessage());
        }
    }

    public function updateKaryawan(Request $request, $id)
    {
        $request->validate([
            'nama'       => 'required|string|max:150',
            'jabatan'    => 'required|string|max:100',
            'departemen' => 'nullable|string|max:100',
            'email'      => 'nullable|string|max:150',
            'telepon'    => 'nullable|string|max:50',
            'foto_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $karyawan = Karyawan::findOrFail($id);
            $fotoBaru = $this->uploadFoto($request, 'karyawan', $karyawan->foto ?? $karyawan->gambar ?? null);
            $table = $karyawan->getTable();

            $preferred = [
                'nama'       => $request->nama,
                'jabatan'    => $request->jabatan,
                'departemen' => $request->departemen ?: 'Operasional',
                'email'      => $request->email ?: ($karyawan->email ?? '-'),
                'telepon'    => $request->telepon ?: ($karyawan->telepon ?? '-'),
            ];

            if ($request->hasFile('foto_file')) {
                $preferred['foto'] = $fotoBaru;
                $preferred['gambar'] = $fotoBaru;
            }

            $payload = $this->buildSafePayload($table, $preferred, false);

            Karyawan::unguarded(function () use ($karyawan, $payload) {
                $karyawan->update($payload);
            });

            return redirect()->route('admin.dashboard', ['tab' => 'karyawan'])
                ->with('success', 'Data karyawan berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.dashboard', ['tab' => 'karyawan'])
                ->withInput()
                ->with('error', 'Gagal mengedit karyawan: ' . $e->getMessage());
        }
    }

    public function destroyKaryawan($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $oldFoto = $karyawan->foto ?? $karyawan->gambar ?? null;
        if ($oldFoto && file_exists(public_path('images/' . $oldFoto))) {
            @unlink(public_path('images/' . $oldFoto));
        }
        $karyawan->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'karyawan'])
            ->with('success', 'Data karyawan berhasil dihapus.');
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:150',
            'kategori'  => 'nullable|string|max:100',
            'harga'     => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $foto = $this->uploadFoto($request, 'menu', null);
            $table = (new Menu())->getTable();
            $nameCol = $this->menuNameColumn();
            $hargaClean = (int) round((float) ($request->harga ?? 0));

            $payload = $this->buildSafePayload($table, [
                $nameCol    => $request->nama_menu,
                'nama_menu' => $request->nama_menu,
                'nama'      => $request->nama_menu,
                'name'      => $request->nama_menu,
                'judul'     => $request->nama_menu,
                'kategori'  => $request->kategori ?: 'Umum',
                'harga'     => $hargaClean,
                'price'     => $hargaClean,
                'deskripsi' => $request->deskripsi ?: '-',
                'foto'      => $foto ?? '',
                'gambar'    => $foto ?? '',
                'image'     => $foto ?? '',
            ], true);

            Menu::unguarded(function () use ($payload) {
                Menu::create($payload);
            });

            return redirect()->route('admin.dashboard', ['tab' => 'menu'])
                ->with('success', 'Data menu berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.dashboard', ['tab' => 'menu'])
                ->withInput()
                ->with('error', 'Gagal menambah menu: ' . $e->getMessage());
        }
    }

    public function updateMenu(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:150',
            'kategori'  => 'nullable|string|max:100',
            'harga'     => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $menu = Menu::findOrFail($id);
            $oldFoto = $menu->foto ?? $menu->gambar ?? $menu->image ?? null;
            $fotoBaru = $this->uploadFoto($request, 'menu', $oldFoto);
            $table = $menu->getTable();
            $nameCol = $this->menuNameColumn();

            $currentHarga = $menu->harga ?? $menu->price ?? 0;
            $hargaClean = $request->filled('harga')
                ? (int) round((float) $request->harga)
                : (int) round((float) $currentHarga);

            $preferred = [
                $nameCol    => $request->nama_menu,
                'nama_menu' => $request->nama_menu,
                'nama'      => $request->nama_menu,
                'name'      => $request->nama_menu,
                'judul'     => $request->nama_menu,
                'kategori'  => $request->kategori ?: ($menu->kategori ?? 'Umum'),
                'harga'     => $hargaClean,
                'price'     => $hargaClean,
                'deskripsi' => $request->deskripsi ?? ($menu->deskripsi ?? '-'),
            ];

            if ($request->hasFile('foto_file')) {
                $preferred['foto'] = $fotoBaru;
                $preferred['gambar'] = $fotoBaru;
                $preferred['image'] = $fotoBaru;
            }

            $payload = $this->buildSafePayload($table, $preferred, false);

            Menu::unguarded(function () use ($menu, $payload) {
                $menu->update($payload);
            });

            return redirect()->route('admin.dashboard', ['tab' => 'menu'])
                ->with('success', 'Data menu berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.dashboard', ['tab' => 'menu'])
                ->withInput()
                ->with('error', 'Gagal mengedit menu: ' . $e->getMessage());
        }
    }

    public function destroyMenu($id)
    {
        $menu = Menu::findOrFail($id);
        $oldFoto = $menu->foto ?? $menu->gambar ?? $menu->image ?? null;
        if ($oldFoto && file_exists(public_path('images/' . $oldFoto))) {
            @unlink(public_path('images/' . $oldFoto));
        }
        $menu->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'menu'])
            ->with('success', 'Data menu berhasil dihapus.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
        }
        $request->session()->forget(['admin_logged_in', 'admin_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }
}