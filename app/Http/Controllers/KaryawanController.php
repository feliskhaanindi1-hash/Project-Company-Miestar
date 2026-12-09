<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        // Mengambil data karyawan dengan pagination 5 data per slide/halaman
        $karyawans = Karyawan::paginate(5);

        return view('karyawan.index', compact('karyawans'));
    }
}