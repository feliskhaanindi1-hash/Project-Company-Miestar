<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $makanan = Menu::where('kategori', 'Makanan Berat')->get();
        $minuman = Menu::where('kategori', 'Minuman')->get();
        $snack = Menu::where('kategori', 'Snack')->get();

        return view('karyawan.menu', compact('makanan', 'minuman', 'snack'));
    }
}