<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Fachrul Rozi',
                'jabatan' => 'Manager',
                'departemen' => 'Manajemen',
                'email' => 'ozii@miestar.test',
                'telepon' => '081200000018',
                'alamat' => 'Jakarta Timur',
                'foto' => 'fachrul.jpg',
            ],
            [
                'nama' => 'Juan',
                'jabatan' => 'Supervisor',
                'departemen' => 'Pelayanan',
                'email' => 'juan@miestar.test',
                'telepon' => '081200000011',
                'alamat' => 'Jakarta Barat',
                'foto' => 'juan.jpg',
            ],
            [
                'nama' => 'Viro',
                'jabatan' => 'Supervisor',
                'departemen' => 'Pelayanan',
                'email' => 'Viro@miestar.test',
                'telepon' => '081200000012',
                'alamat' => 'Bogor',
                'foto' => 'viro.jpg',
            ],
            [
                'nama' => 'Feliskha Anindi',
                'jabatan' => 'Frontliner',
                'departemen' => 'Pelayanan',
                'email' => 'feliskha@miestar.test',
                'telepon' => '081200000013',
                'alamat' => 'Jakarta Selatan',
                'foto' => 'feliskha.jpg',
            ],
            [
                'nama' => 'Haikal',
                'jabatan' => 'Frontliner',
                'departemen' => 'Pelayanan',
                'email' => 'ikall@miestar.test',
                'telepon' => '081200000014',
                'alamat' => 'Jakarta Timur',
                'foto' => 'haikal.jpg',
            ],
            [
                'nama' => 'Bintang',
                'jabatan' => 'Cook Helper',
                'departemen' => 'Pelayanan',
                'email' => 'ntanggg@miestar.test',
                'telepon' => '081200000015',
                'alamat' => 'Jakarta Selatan',
                'foto' => 'bintang.jpg',
            ],
            [
                'nama' => 'Rizky',
                'jabatan' => 'Supervisor',
                'departemen' => 'Pelayanan',
                'email' => 'ikyy@miestar.test',
                'telepon' => '081200000016',
                'alamat' => 'Jakarta Selatan',
                'foto' => 'rizky.jpg',
            ],
            [
                'nama' => 'Baffi Ilhamullah',
                'jabatan' => 'Cook Helper',
                'departemen' => 'Pelayanan',
                'email' => 'bafii@miestar.test',
                'telepon' => '081200000017',
                'alamat' => 'Jakarta Selatan',
                'foto' => 'baffi.jpg',
            ],
            [
                'nama' => 'Jovanka',
                'jabatan' => 'Frontliner',
                'departemen' => 'Pelayanan',
                'email' => 'jovvkn@miestar.test',
                'telepon' => '081200000020',
                'alamat' => 'Jakarta Timur',
                'foto' => 'jovanka.jpg',
            ],
            [
                'nama' => 'Putri Sabrina',
                'jabatan' => 'Frontliner',
                'departemen' => 'Pelayanan',
                'email' => 'caca@miestar.test',
                'telepon' => '081200000010',
                'alamat' => 'Jakarta Selatan',
                'foto' => 'putri.jpg',
            ],
        ];

        foreach ($data as $item) {
            Karyawan::create($item);
        }
    }
}