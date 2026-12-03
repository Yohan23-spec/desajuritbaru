<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PotensiController extends Controller
{
    private $potensiData = [
        'pertanian' => [
            'slug' => 'pertanian',
            'title' => 'Lahan Pertanian Padi & Palawija',
            'category' => 'Pertanian',
            'badge' => 'Sektor Utama',
            'image' => 'https://images.unsplash.com/photo-1590005354167-6da97ce572dc?auto=format&fit=crop&w=800&q=80',
            'short_desc' => 'Hasil komoditas padi dan palawija unggulan masyarakat Desa Jurit Baru.',
            'description' => 'Sektor pertanian merupakan tulang punggung perekonomian masyarakat Desa Jurit Baru. Lahan persawahan yang subur di kaki pegunungan didukung sistem irigasi yang terjaga menghasilkan beras berkategori unggul serta aneka hasil palawija berkualitas tinggi.',
            'location' => 'Persawahan Dusun Jurit, Desa Jurit Baru',
            'contact' => '0812-3456-7890 (Kelompok Tani Desa)'
        ],
        'perkebunan' => [
            'slug' => 'perkebunan',
            'title' => 'Perkebunan Buah & Komoditas Agro',
            'category' => 'Agro',
            'badge' => 'Agro',
            'image' => 'https://images.unsplash.com/photo-1587595431973-160d0d94add1?auto=format&fit=crop&w=800&q=80',
            'short_desc' => 'Kawasan perkebunan buah segar dan produk agro berdaya saing tinggi.',
            'description' => 'Iklim sejuk pedesaan sangat mendukung budidaya perkebunan buah-buahan lokal. Hasil panen dipasarkan ke berbagai pasar tradisional maupun sentra buah di Lombok Timur.',
            'location' => 'Kawasan Agro Perkebunan Jurit Baru',
            'contact' => '0812-3456-7891 (Pengelola Agro)'
        ],
        'umkm' => [
            'slug' => 'umkm',
            'title' => 'Produk UMKM & Olahan Makanan Lokal',
            'category' => 'UMKM',
            'badge' => 'Ekonomi Lokal',
            'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80',
            'short_desc' => 'Hasil kerajinan tangan serta camilan olahan khas buatan warga.',
            'description' => 'Pelaku UMKM di Desa Jurit Baru aktif memproduksi aneka olahan kuliner tradisional dan kerajinan. Sektor ini menggerakkan ekonomi kreatif keluarga warga desa.',
            'location' => 'Sentra UMKM Desa Jurit Baru',
            'contact' => '0812-3456-7892 (Koperasi Warga)'
        ],
        'wisata' => [
            'slug' => 'wisata',
            'title' => 'Pesona Alam & Titik Rekreasi Desa',
            'category' => 'Wisata',
            'badge' => 'Eksplorasi',
            'image' => 'https://images.unsplash.com/photo-1558284524-74898150ab6c?auto=format&fit=crop&w=800&q=80',
            'short_desc' => 'Keindahan lanskap pegunungan, udara bersih, dan spot wisata alam.',
            'description' => 'Pemandangan alam pegunungan yang asri serta hawa sejuk menjadikan Jurit Baru tujuan ideal untuk rekreasi keluarga, jalur santai, dan potensi pengembangan desa wisata.',
            'location' => 'Area Wisata Alam Jurit Baru',
            'contact' => '0812-3456-7893 (Pokdarwis)'
        ],
    ];

    public function index(Request $request)
    {
        $category = $request->query('kategori');
        $items = $this->potensiData;

        if ($category) {
            $items = array_filter($items, function ($item) use ($category) {
                return strtolower($item['category']) === strtolower($category);
            });
        }

        return view('pages.potensi.index', [
            'potensiItems' => $items,
            'selectedCategory' => $category
        ]);
    }

    public function show($slug)
    {
        if (!array_key_exists($slug, $this->potensiData)) {
            abort(404);
        }

        return view('pages.potensi.show', [
            'item' => $this->potensiData[$slug]
        ]);
    }
}