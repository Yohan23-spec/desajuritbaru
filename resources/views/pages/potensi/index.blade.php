@extends('layouts.app')

@section('title', 'Potensi Desa | Desa Jurit Baru')
@section('description', 'Jelajahi potensi keasrian alam, sektor pertanian, perkebunan, dan produk UMKM Desa Jurit Baru.')

@section('content')
<main id="konten">
    @include('components.page-banner', [
        'title' => 'Potensi Desa',
        'subtitle' => 'Desa Jurit Baru memiliki berbagai potensi unggulan yang menjadi kekuatan dan peluang untuk meningkatkan kesejahteraan masyarakat.',
        'breadcrumb' => 'Potensi Desa'
    ])

    <!-- UPDATE: Mengganti max-w-7xl mx-auto menjadi w-full -->
    <section class="w-full px-4 py-12 sm:px-8 lg:px-12">
        <!-- Layout 3 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- KOLOM KIRI: Sidebar Navigasi -->
            <aside class="lg:col-span-3 lg:sticky lg:top-24 bg-primary-light rounded-3xl p-6 flex flex-col justify-between h-full min-h-[500px]">
                <nav class="flex flex-col gap-2">
                    <a href="{{ url('/potensi') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ !$selectedCategory ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                        <svg class="w-5 h-5 {{ !$selectedCategory ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Semua Potensi
                    </a>
                    <a href="{{ url('/potensi?kategori=pertanian') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'pertanian' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                        <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'pertanian' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        Pertanian
                    </a>
                    <a href="{{ url('/potensi?kategori=umkm') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'umkm' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                        <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'umkm' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        UMKM
                    </a>
                    <a href="{{ url('/potensi?kategori=wisata') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'wisata' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                        <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'wisata' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        Wisata
                    </a>
                    <a href="{{ url('/potensi?kategori=kerajinan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'kerajinan' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                        <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'kerajinan' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Kerajinan
                    </a>
                    <a href="{{ url('/potensi?kategori=perikanan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'perikanan' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                         <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'perikanan' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Perikanan
                    </a>
                    <a href="{{ url('/potensi?kategori=peternakan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'peternakan' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                         <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'peternakan' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Peternakan
                    </a>
                    <a href="{{ url('/potensi?kategori=produk-unggulan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ strtolower($selectedCategory) === 'produk-unggulan' ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-white/50' }}">
                        <svg class="w-5 h-5 {{ strtolower($selectedCategory) === 'produk-unggulan' ? 'text-primary' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        Produk Unggulan
                    </a>
                </nav>
                
                <div class="mt-12 text-center opacity-40">
                    <p class="font-handwriting text-xl text-primary -rotate-6 transform inline-block">Bersama Mengembangkan<br>Potensi Desa</p>
                    <svg class="w-24 h-24 mx-auto mt-4 text-primary" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.69 2 6 4.69 6 8c0 1.86.85 3.52 2.19 4.64C7.03 13.9 6 15.69 6 17.8c0 1.22.49 2.33 1.28 3.14L12 22l4.72-1.06C17.51 20.13 18 19.02 18 17.8c0-2.11-1.03-3.9-2.19-5.16C17.15 11.52 18 9.86 18 8c0-3.31-2.69-6-6-6zm0 18l-3-2v-2h6v2l-3 2zm3-6h-6v-2h6v2zm-3-4c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                    </svg>
                </div>
            </aside>

            <!-- KOLOM TENGAH: Konten Utama -->
            <div class="lg:col-span-6">
                <!-- Header Konten -->
                <div class="mb-8">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-1 h-4 bg-primary rounded-full"></div>
                        <span class="text-sm font-semibold text-primary">Potensi Unggulan</span>
                    </div>
                    <h2 class="font-heading text-3xl font-bold text-slate-800 mb-3">Beragam Potensi, Satu Tujuan</h2>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Dari hasil alam, produk UMKM, hingga kekayaan budaya, Desa Jurit Baru memiliki potensi yang siap dikembangkan untuk masa depan yang lebih baik.
                    </p>
                </div>

                <!-- Filter Pills -->
                <div class="flex flex-wrap items-center gap-2 mb-8">
                    <a href="{{ url('/potensi') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ !$selectedCategory ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Semua</a>
                    <a href="{{ url('/potensi?kategori=pertanian') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'pertanian' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Pertanian</a>
                    <a href="{{ url('/potensi?kategori=umkm') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'umkm' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">UMKM</a>
                    <a href="{{ url('/potensi?kategori=wisata') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'wisata' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Wisata</a>
                    <a href="{{ url('/potensi?kategori=kerajinan') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'kerajinan' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Kerajinan</a>
                    <a href="{{ url('/potensi?kategori=perikanan') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'perikanan' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Perikanan</a>
                    <a href="{{ url('/potensi?kategori=peternakan') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'peternakan' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Peternakan</a>
                    <a href="{{ url('/potensi?kategori=produk-unggulan') }}" class="px-5 py-2 rounded-full text-xs font-semibold transition border {{ strtolower($selectedCategory) === 'produk-unggulan' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">Produk Unggulan</a>
                </div>

                <!-- Grid Kartu Potensi (Dinamis dari Controller) -->
                @if(count($potensiItems) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($potensiItems as $item)
                        <!-- Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition-shadow group flex flex-col">
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                
                                <!-- Badge Kategori Overlay -->
                                @php
                                    $iconSvg = '';
                                    $cat = strtolower($item['category']);
                                    if($cat == 'pertanian') {
                                        $iconSvg = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
                                    } elseif($cat == 'umkm') {
                                        $iconSvg = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>';
                                    } elseif($cat == 'wisata') {
                                        $iconSvg = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>';
                                    } else {
                                        $iconSvg = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                                    }
                                @endphp
                                <div class="absolute bottom-4 left-4 bg-primary text-white text-xs font-semibold px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-md">
                                    {!! $iconSvg !!}
                                    {{ $item['category'] }}
                                </div>
                            </div>
                            
                            <div class="p-5 flex flex-col flex-grow">
                                <h3 class="font-heading font-bold text-lg text-slate-800 mb-2 leading-tight">{{ $item['title'] }}</h3>
                                <p class="text-slate-500 text-xs leading-relaxed mb-4 line-clamp-3">{{ $item['description'] ?? $item['short_desc'] }}</p>
                                
                                <div class="mt-auto pt-4 border-t border-slate-100">
                                    <a href="{{ url('/potensi/' . $item['slug']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:text-primary-dark transition-colors group-hover:translate-x-1 duration-300">
                                        Lihat Detail
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 bg-white rounded-3xl border border-slate-200">
                        <p class="text-slate-500 text-sm">Tidak ada potensi pada kategori ini.</p>
                        <a href="{{ url('/potensi') }}" class="mt-4 inline-flex px-5 py-2 bg-primary text-white rounded-full text-xs font-semibold hover:bg-primary-dark transition">Lihat Semua Potensi</a>
                    </div>
                @endif
            </div>

            <!-- KOLOM KANAN: Sidebar Statistik & CTA -->
            <aside class="lg:col-span-3 lg:sticky lg:top-24 flex flex-col gap-6">
                <!-- Kartu Statistik -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-6 border-b border-slate-100 pb-4">
                        <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/></svg>
                        <h3 class="font-heading font-bold text-slate-800">Statistik Potensi Desa</h3>
                    </div>
                    
                    <ul class="space-y-6">
                        <li class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="bg-primary-light p-2 rounded-lg text-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                </div>
                                <span class="text-xs text-slate-600 font-medium">Luas Lahan Pertanian</span>
                            </div>
                            <span class="text-sm font-bold text-slate-800">320 Ha</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="bg-primary-light p-2 rounded-lg text-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                </div>
                                <span class="text-xs text-slate-600 font-medium">Jumlah UMKM</span>
                            </div>
                            <span class="text-sm font-bold text-slate-800">18 Unit</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="bg-primary-light p-2 rounded-lg text-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path></svg>
                                </div>
                                <span class="text-xs text-slate-600 font-medium">Objek Wisata</span>
                            </div>
                            <span class="text-sm font-bold text-slate-800">3 Lokasi</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="bg-primary-light p-2 rounded-lg text-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </div>
                                <span class="text-xs text-slate-600 font-medium">Peternak Sapi</span>
                            </div>
                            <span class="text-sm font-bold text-slate-800">25 Orang</span>
                        </li>
                    </ul>
                </div>

                <!-- Kartu CTA -->
                <div class="bg-primary rounded-3xl text-white p-6 relative overflow-hidden shadow-lg">
                    <!-- Ornamen Latar -->
                    <div class="absolute -right-6 -bottom-6 opacity-10">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                    </div>
                    
                    <div class="relative z-10">
                        <div class="flex items-start gap-3 mb-4">
                            <svg class="w-8 h-8 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <h3 class="font-heading font-bold text-lg leading-tight">Dukung & Kembangkan Potensi Desa</h3>
                        </div>
                        <p class="text-xs text-white/80 leading-relaxed mb-6">
                            Mari bersama-sama menjaga dan mengembangkan potensi desa agar memberikan manfaat lebih besar bagi seluruh masyarakat.
                        </p>
                        <a href="{{ url('/kontak') }}" class="block w-full text-center bg-white text-primary text-xs font-bold py-3 rounded-full hover:bg-slate-50 transition-colors">
                            Hubungi Pemerintah Desa &rarr;
                        </a>
                    </div>
                </div>
            </aside>

        </div>
    </section>
</main>
@endsection