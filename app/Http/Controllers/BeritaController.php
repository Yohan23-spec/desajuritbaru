<?php

namespace App\Http\Controllers;

use App\Models\Berita; // Memanggil Model Berita
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    // Menampilkan daftar semua berita di halaman publik
    public function index()
    {
        // Mengambil data berita dari database, diurutkan dari yang terbaru
        // get() berarti ambil semua. Jika nanti datanya banyak, bisa diganti paginate(6)
        $beritaItems = Berita::orderBy('created_at', 'desc')->get();
        
        return view('pages.berita.index', compact('beritaItems'));
    }

    // Menampilkan halaman detail saat satu berita diklik
    public function show($slug)
    {
        // Mencari berita di database berdasarkan slug URL-nya
        // firstOrFail() akan otomatis memunculkan 404 jika berita tidak ditemukan
        $item = Berita::where('slug', $slug)->firstOrFail();
        
        return view('pages.berita.show', compact('item'));
    }
}