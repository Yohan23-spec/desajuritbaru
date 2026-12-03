@extends('layouts.app')
@section('title', 'Berita & Kegiatan | Desa Jurit Baru')

@section('content')
<main id="konten" class="bg-slate-50 pb-20">
  <!-- Memanggil Banner dengan Prop Baru -->
  @include('components.page-banner', [
      'title' => 'Berita & Kegiatan',
      'subtitle' => 'Informasi terkini tentang kegiatan, program, dan berita seputar Desa Jurit Baru untuk masyarakat.',
      'breadcrumb' => 'Berita & Kegiatan',
      'motto' => 'Bersama Membangun<br>Desa Jurit Baru'
  ])

  <section class="w-full px-4 py-12 sm:px-6 lg:px-8">
    
    <!-- Tab Navigasi & Layout Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      
      <!-- Kolom Kiri: Konten Utama (Berita) -->
      <div class="lg:col-span-8">
        
        <!-- Tabs -->
        <div class="flex items-center gap-4 mb-8">
          <button class="bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-medium flex items-center gap-2 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            Berita
          </button>
          <button class="bg-white border border-slate-300 text-slate-600 hover:bg-slate-50 px-6 py-2.5 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Kegiatan
          </button>
        </div>

        <!-- Header Section Berita -->
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-xl font-bold text-slate-900 border-l-4 border-primary pl-3">Berita Terbaru</h2>
          <a href="#" class="text-primary text-sm font-medium hover:underline flex items-center gap-1">
            Lihat Semua Berita &rarr;
          </a>
        </div>

        <!-- Grid Kartu Berita -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($beritaItems as $item)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
              <a href="{{ url('/berita/' . $item['slug']) }}" class="block h-44 relative group overflow-hidden">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <!-- Label Kategori menempel di bawah gambar -->
                <span class="absolute bottom-3 left-3 bg-primary/90 backdrop-blur-sm text-white text-[10px] uppercase tracking-wider font-bold px-3 py-1.5 rounded-md">
                  {{ $item['category'] ?? 'Berita' }}
                </span>
              </a>
              
              <div class="p-5 flex flex-col flex-1">
                <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
                  <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                  <span>{{ $item->created_at->format('d M Y') }}</span>
                </div>
                
                <a href="{{ url('/berita/' . $item['slug']) }}" class="font-heading text-lg font-bold text-slate-900 hover:text-primary transition-colors line-clamp-2 mb-2 leading-tight">
                  {{ $item['title'] }}
                </a>
                
                <p class="text-slate-600 text-sm line-clamp-3 mb-4 flex-1">
                  {{ $item['excerpt'] ?? Str::limit(strip_tags($item['content']), 100) }}
                </p>
                
                <a href="{{ url('/berita/' . $item['slug']) }}" class="text-primary text-sm font-semibold flex items-center gap-1 group mt-auto w-max">
                  Baca Selengkapnya <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
              </div>
            </article>
          @endforeach
        </div>

        <!-- Pagination Visual (Statis untuk referensi UI) -->
        <div class="mt-10 flex justify-center">
          <nav class="flex items-center gap-1">
            <button class="w-10 h-10 flex items-center justify-center rounded border border-slate-200 text-slate-400 hover:bg-slate-50">&lsaquo;</button>
            <button class="w-10 h-10 flex items-center justify-center rounded border border-primary bg-primary text-white font-medium">1</button>
            <button class="w-10 h-10 flex items-center justify-center rounded border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium">2</button>
            <button class="w-10 h-10 flex items-center justify-center rounded border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium">3</button>
            <button class="w-10 h-10 flex items-center justify-center rounded border border-slate-200 text-slate-600 hover:bg-slate-50">&rsaquo;</button>
          </nav>
        </div>

      </div>

      <!-- Kolom Kanan: Sidebar -->
      <aside class="lg:col-span-4 space-y-6">
        
        <!-- Pencarian -->
        <div class="bg-white p-2 rounded-xl border border-slate-200 flex items-center">
          <input type="text" placeholder="Cari berita atau kegiatan..." class="w-full px-4 py-2 bg-transparent focus:outline-none text-sm text-slate-700">
          <button class="bg-primary text-white p-2.5 rounded-lg hover:bg-primary-dark transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          </button>
        </div>

        <!-- Filter Widget -->
        <div class="bg-primary-light/30 border border-primary-light rounded-xl p-5 shadow-sm">
          <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            Filter Berita
          </h3>
          
          <div class="mb-5">
            <h4 class="text-sm font-semibold text-slate-800 mb-3">Kategori</h4>
            <div class="space-y-2.5 text-sm text-slate-600">
              <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox" checked class="accent-primary w-4 h-4"> Semua</label>
              <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox" class="accent-primary w-4 h-4"> Pemerintahan</label>
              <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox" class="accent-primary w-4 h-4"> Pembangunan</label>
              <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox" class="accent-primary w-4 h-4"> Kegiatan</label>
              <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox" class="accent-primary w-4 h-4"> Pendidikan</label>
            </div>
          </div>

          <div>
            <h4 class="text-sm font-semibold text-slate-800 mb-3 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
              Tanggal
            </h4>
            <select class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm text-slate-600 bg-white focus:outline-primary">
              <option>Pilih rentang tanggal</option>
              <option>Bulan Ini</option>
              <option>Tahun Ini</option>
            </select>
          </div>
        </div>

        <!-- Kegiatan Mendatang Widget -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
          <div class="flex justify-between items-center mb-5">
            <h3 class="font-bold text-slate-900 flex items-center gap-2">
              <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
              Kegiatan Mendatang
            </h3>
            <a href="#" class="text-xs text-primary font-medium hover:underline">Lihat Semua &rarr;</a>
          </div>
          
          <div class="space-y-4">
            <!-- Item Agenda -->
            <div class="flex gap-4 items-start">
              <div class="bg-primary-light text-primary rounded-lg p-2 text-center min-w-[50px] border border-primary/20">
                <span class="block text-lg font-bold leading-none">20</span>
                <span class="block text-[10px] uppercase font-medium mt-1">Mei</span>
              </div>
              <div>
                <h4 class="text-sm font-bold text-slate-800 line-clamp-1">Posyandu Balita & Lansia</h4>
                <p class="text-xs text-slate-500 mt-1 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 08.00 - 11.00 WIB</p>
                <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Balai Desa Jurit Baru</p>
              </div>
            </div>
            
            <!-- Item Agenda -->
            <div class="flex gap-4 items-start">
              <div class="bg-primary-light text-primary rounded-lg p-2 text-center min-w-[50px] border border-primary/20">
                <span class="block text-lg font-bold leading-none">25</span>
                <span class="block text-[10px] uppercase font-medium mt-1">Mei</span>
              </div>
              <div>
                <h4 class="text-sm font-bold text-slate-800 line-clamp-1">Pelatihan Digitalisasi UMKM</h4>
                <p class="text-xs text-slate-500 mt-1 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 09.00 - 12.00 WIB</p>
                <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Aula Desa Jurit Baru</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Galeri Kegiatan Widget -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
          <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-900">Galeri Kegiatan</h3>
            <a href="{{ url('/galeri') }}" class="text-xs text-primary font-medium hover:underline">Lihat Semua &rarr;</a>
          </div>
          <div class="grid grid-cols-2 gap-2">
             <img src="https://images.unsplash.com/photo-1596422846543-75c6fc197f0a?auto=format&fit=crop&w=300&q=80" alt="Galeri 1" class="w-full h-20 object-cover rounded-lg hover:opacity-90 cursor-pointer">
             <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=300&q=80" alt="Galeri 2" class="w-full h-20 object-cover rounded-lg hover:opacity-90 cursor-pointer">
          </div>
        </div>

      </aside>

    </div>
  </section>
</main>
@endsection