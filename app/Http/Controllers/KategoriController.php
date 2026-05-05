<?php

namespace App\Http\Controllers;

use App\Models\Kategori;

class KategoriController extends Controller
{
    //
    public function index()
    {
        return view('kategori');
    }

    public function admin()
    {
        $kategori = Kategori::all();

        return view('admin-kategori', compact('kategori'));
    }
}
