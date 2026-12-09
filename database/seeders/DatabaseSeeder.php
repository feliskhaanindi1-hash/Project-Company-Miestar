<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Menu
        Menu::truncate();
        Menu::insert([
            ['nama_menu' => 'Mie Kering Telur Ayam', 'kategori' => 'Makanan Berat', 'deskripsi' => 'Mie kenyal gurih dengan topping ayam.', 'harga' => 30000, 'foto' => 'menu1.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Mie Chili Oil Telur Ayam', 'kategori' => 'Makanan Berat', 'deskripsi' => 'Perpaduan pedas nampol.', 'harga' => 30000, 'foto' => 'menu2.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Mie Mala Daging Sapi', 'kategori' => 'Makanan Berat', 'deskripsi' => 'Mie Mala kuah kaldu sapi.', 'harga' => 55000, 'foto' => 'menu3.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Mie Wonton Kuah', 'kategori' => 'Makanan Berat', 'deskripsi' => 'Mie dengan wonton berlimpah.', 'harga' => 30000, 'foto' => 'menu4.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Es Blackcurrent', 'kategori' => 'Minuman', 'deskripsi' => 'Minuman segar dan manis.', 'harga' => 15000, 'foto' => 'menu 5.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Es Lemon Tea', 'kategori' => 'Minuman', 'deskripsi' => 'Lemon segar pilihan.', 'harga' => 15000, 'foto' => 'menu 6.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Es Jasmine Tea', 'kategori' => 'Minuman', 'deskripsi' => 'Teh jasmine wangi.', 'harga' => 15000, 'foto' => 'menu 7.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Es Orange', 'kategori' => 'Minuman', 'deskripsi' => 'Jeruk segar dan manis.', 'harga' => 15000, 'foto' => 'menu 8.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Mie Star Goreng', 'kategori' => 'Snack', 'deskripsi' => 'Mie goreng renyah.', 'harga' => 10000, 'foto' => 'menu 9.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Wonton Ayam Goreng', 'kategori' => 'Snack', 'deskripsi' => 'Pangsit isian ayam tebal.', 'harga' => 25000, 'foto' => 'menu 10.jpg', 'stok' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()]
        ]);

        // 2. Data Karyawan Lengkap dengan Departemen, Telepon, & Alamat
        DB::table('karyawans')->truncate();
        DB::table('karyawans')->insert([
            ['nama' => 'Feliskha Dwi Anindi', 'jabatan' => 'Supervisor', 'departemen' => 'Management', 'telepon' => '087896925019', 'alamat' => 'Jakarta Selatan', 'email' => 'feliskhannindi@gmail.com', 'foto' => 'feliskha.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Fachrul', 'jabatan' => 'Kitchen Staff', 'departemen' => 'Kitchen', 'telepon' => '081234567801', 'alamat' => 'Jakarta', 'email' => 'fachrul@miestar.com', 'foto' => 'fachrul.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Baffi', 'jabatan' => 'Waiters', 'departemen' => 'Service', 'telepon' => '081234567802', 'alamat' => 'Jakarta', 'email' => 'baffi@miestar.com', 'foto' => 'baffi.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Bintang', 'jabatan' => 'Cashier', 'departemen' => 'Finance', 'telepon' => '081234567803', 'alamat' => 'Jakarta', 'email' => 'bintang@miestar.com', 'foto' => 'bintang.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Haikal', 'jabatan' => 'Barista', 'departemen' => 'Bar', 'telepon' => '081234567804', 'alamat' => 'Jakarta', 'email' => 'haikal@miestar.com', 'foto' => 'haikal.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Jovanka', 'jabatan' => 'Waiters', 'departemen' => 'Service', 'telepon' => '081234567805', 'alamat' => 'Jakarta', 'email' => 'jovanka@miestar.com', 'foto' => 'jovanka.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Juan', 'jabatan' => 'Kitchen Staff', 'departemen' => 'Kitchen', 'telepon' => '081234567806', 'alamat' => 'Jakarta', 'email' => 'juan@miestar.com', 'foto' => 'juan.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Putri', 'jabatan' => 'Cashier', 'departemen' => 'Finance', 'telepon' => '081234567807', 'alamat' => 'Jakarta', 'email' => 'putri@miestar.com', 'foto' => 'putri.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rizky', 'jabatan' => 'Barista', 'departemen' => 'Bar', 'telepon' => '081234567808', 'alamat' => 'Jakarta', 'email' => 'rizky@miestar.com', 'foto' => 'rizky.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Viro', 'jabatan' => 'Waiters', 'departemen' => 'Service', 'telepon' => '081234567809', 'alamat' => 'Jakarta', 'email' => 'viro@miestar.com', 'foto' => 'viro.jpg', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}