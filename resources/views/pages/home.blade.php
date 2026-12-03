@extends('layouts.app')

@section('title', 'Profil Desa Jurit Baru | Beranda')
@section('description', 'Sumber informasi terbaru tentang Desa Jurit Baru, Kecamatan Pringgasela, Kabupaten Lombok Timur.')

@section('content')
<main id="konten" class="w-full bg-slate-50">
  
  <!-- 1. HERO SECTION (BANNER UTAMA) -->
  <section class="relative w-full h-[580px] lg:h-[640px] overflow-hidden flex items-center">
    <img 
      src="{{ asset('images/hero-desa.png') }}" 
      alt="Lanskap Alam Desa Jurit Baru" 
      class="absolute inset-0 h-full w-full object-cover object-center"
    />
    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>

    <div class="relative z-10 w-full px-6 lg:px-16 max-w-5xl">
      <h1 class="font-heading text-4xl md:text-6xl lg:text-6xl font-bold leading-tight text-white mb-3">
        Selamat Datang<br>Profil Desa Jurit Baru
      </h1>
      <p class="text-base md:text-xl font-medium text-slate-100 max-w-2xl leading-relaxed">
        Sumber informasi terbaru tentang Desa Jurit Baru
      </p>
    </div>
  </section>

  <!-- 2. SECTION: TENTANG DESA & VISI MISI -->
  <section class="w-full px-6 lg:px-16 py-16 bg-white">
    <div class="w-full">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        
        <!-- Sisi Kiri: Deskripsi & Tombol Selengkapnya -->
        <div class="lg:col-span-5 space-y-6">
          <div class="flex items-center gap-2.5">
            <div class="w-1.5 h-5 bg-primary rounded-full"></div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tentang Desa Jurit Baru</span>
          </div>

          <h2 class="font-heading text-3xl md:text-4xl font-bold text-slate-900 leading-snug">
            Desa Sederhana dengan Potensi Luar Biasa
          </h2>

          <p class="text-slate-600 text-sm leading-relaxed">
            Desa Jurit Baru merupakan salah satu desa yang berada di Kecamatan Pringgasela, dengan masyarakat yang ramah, berbudaya, dan penuh semangat dalam membangun desa. Kami terus berupaya meningkatkan pelayanan, mengembangkan potensi lokal, dan mewujudkan desa yang maju, mandiri, dan sejahtera.
          </p>

          <div>
            <a href="{{ url('/profil') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-xs font-semibold text-white transition hover:bg-primary-dark shadow-sm">
              Selengkapnya &rarr;
            </a>
          </div>
        </div>

        <!-- Bagian Tengah: Foto Kantor Desa -->
        <div class="lg:col-span-4">
          <a href="https://maps.google.com/?q=Kantor+Desa+Jurit+Baru+Pringgasela+Lombok+Timur" target="_blank" rel="noopener noreferrer" class="block relative rounded-2xl overflow-hidden shadow-md group cursor-pointer" title="Klik untuk melihat lokasi di Peta">
            <img src="{{ asset('images/kantor-desa.jpg') }}" alt="Kantor Desa Jurit Baru" class="w-full h-[320px] object-cover group-hover:scale-105 transition duration-500">
            <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-md px-4 py-2 rounded-full text-xs font-semibold text-slate-800 flex items-center gap-2 shadow-sm group-hover:bg-primary group-hover:text-white transition">
              <svg class="w-3.5 h-3.5 text-primary group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg> 
              Buka Peta Lokasi &rarr;
            </div>
          </a>
        </div>

        <!-- Sisi Kanan: Kartu Visi & Misi -->
        <div class="lg:col-span-3">
          <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            <div class="flex items-center gap-2 text-primary font-bold text-sm">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg> 
              Visi & Misi
            </div>

            <div class="space-y-1">
              <span class="text-xs font-bold text-slate-800">Visi</span>
              <p class="text-xs text-slate-600 italic leading-relaxed">"Terwujudnya Desa Jurit Baru yang maju, mandiri, sejahtera, dan berbudaya."</p>
            </div>

            <div class="space-y-1 pt-2 border-t border-slate-200">
              <span class="text-xs font-bold text-slate-800">Misi</span>
              <ol class="text-[11px] text-slate-600 pl-4 list-decimal space-y-1 leading-normal">
                <li>Meningkatkan kualitas pelayanan publik.</li>
                <li>Mengembangkan potensi ekonomi desa.</li>
                <li>Memperkuat kebersamaan dan partisipasi masyarakat.</li>
                <li>Melestarikan lingkungan hidup dan budaya lokal.</li>
              </ol>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- 3. SECTION: POTENSI DESA -->
  <section class="w-full px-6 lg:px-16 py-16 bg-slate-50">
    <div class="w-full">
      
      <div class="flex items-center gap-2.5 mb-8">
        <div class="w-1.5 h-5 bg-primary rounded-full"></div>
        <h2 class="font-heading text-lg font-bold text-slate-900">Potensi Desa</h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Kartu 1: Pertanian -->
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/70 shadow-sm hover:shadow-md transition group">
          <a href="{{ url('/potensi?kategori=pertanian') }}" class="block h-44 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=400&q=80" alt="Pertanian" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
          </a>
          <div class="p-5 flex flex-col justify-between h-[calc(100%-11rem)]">
            <div>
              <a href="{{ url('/potensi?kategori=pertanian') }}" class="flex items-center gap-2 mb-2 group-hover:text-primary transition-colors">
                <div class="p-1.5 bg-emerald-50 rounded-full text-primary">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">Pertanian</h3>
              </a>
              <p class="text-xs text-slate-500 leading-relaxed mb-4">Padi, palawija, dan hortikultura menjadi unggulan utama desa kami.</p>
            </div>
            <div class="flex justify-end">
              <a href="{{ url('/potensi?kategori=pertanian') }}" class="text-primary hover:text-primary-dark transition" aria-label="Detail Pertanian">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Kartu 2: UMKM -->
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/70 shadow-sm hover:shadow-md transition group">
          <a href="{{ url('/potensi?kategori=umkm') }}" class="block h-44 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80" alt="UMKM" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
          </a>
          <div class="p-5 flex flex-col justify-between h-[calc(100%-11rem)]">
            <div>
              <a href="{{ url('/potensi?kategori=umkm') }}" class="flex items-center gap-2 mb-2 group-hover:text-primary transition-colors">
                <div class="p-1.5 bg-emerald-50 rounded-full text-primary">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">UMKM</h3>
              </a>
              <p class="text-xs text-slate-500 leading-relaxed mb-4">Produk olahan makanan, kerajinan tangan, dan produk lokal lainnya.</p>
            </div>
            <div class="flex justify-end">
              <a href="{{ url('/potensi?kategori=umkm') }}" class="text-primary hover:text-primary-dark transition" aria-label="Detail UMKM">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Kartu 3: Wisata -->
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/70 shadow-sm hover:shadow-md transition group">
          <a href="{{ url('/potensi?kategori=wisata') }}" class="block h-44 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" alt="Wisata" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
          </a>
          <div class="p-5 flex flex-col justify-between h-[calc(100%-11rem)]">
            <div>
              <a href="{{ url('/potensi?kategori=wisata') }}" class="flex items-center gap-2 mb-2 group-hover:text-primary transition-colors">
                <div class="p-1.5 bg-emerald-50 rounded-full text-primary">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">Wisata</h3>
              </a>
              <p class="text-xs text-slate-500 leading-relaxed mb-4">Keindahan alam dan budaya lokal yang menarik untuk dikunjungi.</p>
            </div>
            <div class="flex justify-end">
              <a href="{{ url('/potensi?kategori=wisata') }}" class="text-primary hover:text-primary-dark transition" aria-label="Detail Wisata">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Kartu 4: Kerajinan -->
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/70 shadow-sm hover:shadow-md transition group">
          <a href="{{ url('/potensi?kategori=kerajinan') }}" class="block h-44 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1528698827591-e19ccd7bc23d?auto=format&fit=crop&w=400&q=80" alt="Kerajinan" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
          </a>
          <div class="p-5 flex flex-col justify-between h-[calc(100%-11rem)]">
            <div>
              <a href="{{ url('/potensi?kategori=kerajinan') }}" class="flex items-center gap-2 mb-2 group-hover:text-primary transition-colors">
                <div class="p-1.5 bg-emerald-50 rounded-full text-primary">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">Kerajinan</h3>
              </a>
              <p class="text-xs text-slate-500 leading-relaxed mb-4">Kerajinan tangan khas desa yang bernilai ekonomis tinggi.</p>
            </div>
            <div class="flex justify-end">
              <a href="{{ url('/potensi?kategori=kerajinan') }}" class="text-primary hover:text-primary-dark transition" aria-label="Detail Kerajinan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- 4. SECTION: BERITA TERBARU & DATA DESA -->
  <section class="w-full px-6 lg:px-16 py-16 bg-white">
    <div class="w-full">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Kolom Berita Terbaru (8 Span) -->
        <div class="lg:col-span-8 space-y-6">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
              <div class="w-1.5 h-5 bg-primary rounded-full"></div>
              <h2 class="font-heading text-lg font-bold text-slate-900">Berita Terbaru</h2>
            </div>
            <a href="{{ url('/berita') }}" class="text-xs font-semibold text-primary hover:text-primary-dark transition">Lihat Semua Berita &rarr;</a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            {{-- Loop untuk menampilkan data berita terbaru secara dinamis --}}
            @forelse($beritaTerbaru as $item)
              <a href="{{ route('berita.show', $item->slug) }}" class="group block bg-white rounded-xl overflow-hidden border border-slate-100 hover:shadow-md transition">
                <div class="aspect-video overflow-hidden">
                  <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-4">
                  <p class="text-[11px] text-slate-400 mb-1">{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}</p>
                  <h3 class="font-bold text-xs md:text-sm text-slate-800 leading-snug group-hover:text-primary transition">{{ $item->title }}</h3>
                </div>
              </a>
            @empty
              {{-- Pesan jika belum ada berita yang diunggah Admin --}}
              <div class="col-span-1 md:col-span-3 text-center py-8">
                <p class="text-sm text-slate-500">Belum ada berita terbaru saat ini.</p>
              </div>
            @endforelse

          </div>
        </div>

        <!-- Kolom Data Desa (4 Span) -->
        <div class="lg:col-span-4 space-y-6">
          <div class="flex items-center gap-2.5">
            <div class="w-1.5 h-5 bg-primary rounded-full"></div>
            <h2 class="font-heading text-lg font-bold text-slate-900">Data Desa</h2>
          </div>

          <div class="bg-emerald-50/60 border border-emerald-100 rounded-2xl p-6 space-y-6 shadow-sm">
            
            <!-- Item 1 -->
            <div class="flex items-center gap-4">
              <div class="p-3 bg-white rounded-xl text-primary shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
              </div>
              <div>
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Jumlah Penduduk</p>
                <p class="font-bold text-xl text-slate-900 leading-tight">2.347 <span class="text-xs font-normal text-slate-600">Jiwa</span></p>
              </div>
            </div>

            <!-- Item 2 -->
            <div class="flex items-center gap-4">
              <div class="p-3 bg-white rounded-xl text-primary shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
              </div>
              <div>
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Jumlah Kepala Keluarga</p>
                <p class="font-bold text-xl text-slate-900 leading-tight">689 <span class="text-xs font-normal text-slate-600">KK</span></p>
              </div>
            </div>

            <!-- Item 3 -->
            <div class="flex items-center gap-4">
              <div class="p-3 bg-white rounded-xl text-primary shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
              </div>
              <div>
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Luas Wilayah</p>
                <p class="font-bold text-xl text-slate-900 leading-tight">524 <span class="text-xs font-normal text-slate-600">Ha</span></p>
              </div>
            </div>

          </div>
        </div>

      </div>

    </div>
  </section>

</main>
@endsection