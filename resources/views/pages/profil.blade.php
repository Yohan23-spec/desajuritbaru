@extends('layouts.app')

@section('title', 'Profil Desa | Desa Jurit Baru')
@section('description', 'Mengenal lebih dekat Desa Jurit Baru, mulai dari sejarah, visi misi, struktur pemerintahan, hingga informasi wilayah.')

@section('content')
<main id="konten" class="bg-white pb-20">
  
  <!-- Banner Header Halaman -->
  @include('components.page-banner', [
      'title' => 'Profil Desa',
      'subtitle' => 'Mengenal lebih dekat Desa Jurit Baru, mulai dari sejarah, visi misi, struktur pemerintahan, hingga informasi wilayah.',
      'breadcrumb' => 'Profil Desa'
  ])

  <div class="w-full px-4 sm:px-6 lg:px-8 mt-[-2rem] relative z-20">
    
    <!-- Tab Navigasi -->
    <div class="bg-white rounded-xl shadow-md border border-slate-100 p-2 flex flex-wrap lg:flex-nowrap gap-2 overflow-x-auto">
      <a href="#tentang" class="flex-1 whitespace-nowrap px-4 py-3 rounded-lg bg-primary text-white text-sm font-semibold flex items-center justify-center gap-2 transition hover:bg-primary-dark">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
        Tentang Desa
      </a>
      <a href="#sejarah" class="flex-1 whitespace-nowrap px-4 py-3 rounded-lg text-slate-600 text-sm font-medium flex items-center justify-center gap-2 transition hover:bg-slate-50 hover:text-primary border border-transparent">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Sejarah Desa
      </a>
      <a href="#visimisi" class="flex-1 whitespace-nowrap px-4 py-3 rounded-lg text-slate-600 text-sm font-medium flex items-center justify-center gap-2 transition hover:bg-slate-50 hover:text-primary border border-transparent">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Visi & Misi
      </a>
      <a href="#pemerintahan" class="flex-1 whitespace-nowrap px-4 py-3 rounded-lg text-slate-600 text-sm font-medium flex items-center justify-center gap-2 transition hover:bg-slate-50 hover:text-primary border border-transparent">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        Struktur Pemerintahan
      </a>
      <a href="{{ route('profil.wilayah-geografis') }}" class="flex-1 whitespace-nowrap px-4 py-3 rounded-lg text-slate-600 text-sm font-medium flex items-center justify-center gap-2 transition hover:bg-slate-50 hover:text-primary border border-transparent">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
        Wilayah & Geografis
      </a>
    </div>

    <!-- Area Konten Utama: 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-10">
      
      <!-- KIRI: Konten Utama (8 Kolom) -->
      <div class="lg:col-span-8 space-y-12">
        
        <!-- Section: Tentang Desa -->
        <section id="tentang">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-1.5 h-6 bg-primary rounded-full"></div>
            <h2 class="font-heading text-2xl font-bold text-slate-800">Tentang Desa Jurit Baru</h2>
          </div>
          <div class="flex flex-col sm:flex-row gap-6">
            <img src="https://images.unsplash.com/photo-1518557984649-7b161c230cfa?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Balai Desa Jurit Baru" class="w-full sm:w-1/2 object-cover rounded-xl shadow-sm h-64">
            <div class="w-full sm:w-1/2 flex flex-col justify-between">
              <div class="space-y-3 text-slate-600 text-sm leading-relaxed">
                <p>Desa Jurit Baru merupakan salah satu desa yang berada di Kecamatan Priggasela, Kabupaten Lombok Timur, Provinsi Nusatenggara Barat. Desa ini dikenal dengan masyarakatnya yang ramah, gotong royong, serta memiliki potensi sumber daya alam.</p>
                <p>Dengan semangat kebersamaan, Desa Jurit Baru terus berkembang menuju desa yang mandiri, maju, dan sejahtera.</p>
              </div>
              
              <!-- Stat Boxes -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
                <div class="bg-primary-light p-3 rounded-lg flex items-center gap-3 border border-emerald-100">
                  <div class="text-primary"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg></div>
                  <div>
                    <div class="text-[10px] text-slate-500 font-medium">Jumlah Penduduk</div>
                    <div class="text-xs font-bold text-slate-800">2.347 Jiwa</div>
                  </div>
                </div>
                <div class="bg-primary-light p-3 rounded-lg flex items-center gap-3 border border-emerald-100">
                  <div class="text-primary"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg></div>
                  <div>
                    <div class="text-[10px] text-slate-500 font-medium">Kepala Keluarga</div>
                    <div class="text-xs font-bold text-slate-800">689 KK</div>
                  </div>
                </div>
                <div class="bg-primary-light p-3 rounded-lg flex items-center gap-3 border border-emerald-100">
                  <div class="text-primary"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>
                  <div>
                    <div class="text-[10px] text-slate-500 font-medium">Luas Wilayah</div>
                    <div class="text-xs font-bold text-slate-800">524 Ha</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Section: Sejarah -->
        <section id="sejarah" class="pt-6 border-t border-slate-100">
          <div class="flex items-center gap-3 mb-6">
            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h2 class="font-heading text-2xl font-bold text-slate-800">Sejarah Singkat</h2>
          </div>
          <div class="flex flex-col sm:flex-row gap-6 items-center">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sejarah Desa" class="w-full sm:w-1/3 object-cover rounded-xl shadow-sm h-48">
            <div class="w-full sm:w-2/3 space-y-3 text-slate-600 text-sm leading-relaxed">
              <p>Desa Jurit Baru awalnya merupakan bagian dari wilayah Desa Jurit Lama. Seiring dengan perkembangan dan jumlah penduduk yang semakin meningkat, pada tahun 1982 Desa Jurit Baru resmi dimekarkan menjadi desa tersendiri berdasarkan keputusan pemerintah daerah.</p>
              <p>Sejak saat itu, Desa Jurit Baru terus berkembang dengan berbagai program pembangunan di bidang infrastruktur, pendidikan, kesehatan, dan ekonomi masyarakat.</p>
            </div>
          </div>
        </section>

        <!-- GRID BERDAMPINGAN: Visi Misi (Kiri) & Struktur Pemerintahan (Kanan) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-slate-100">
          
          <!-- Section KIRI: Visi & Misi -->
          <section id="visimisi" class="flex flex-col h-full">
            <div class="flex items-center gap-3 mb-6">
              <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <h2 class="font-heading text-2xl font-bold text-slate-800">Visi & Misi</h2>
            </div>
            
            <div class="space-y-5 flex-1">
              <!-- Card Visi -->
              <div class="relative bg-gradient-to-br from-primary/10 to-primary-light p-6 rounded-xl border border-emerald-200 overflow-hidden shadow-sm">
                <!-- Ikon Kutipan Latar Belakang -->
                <svg class="absolute top-2 right-2 w-16 h-16 text-primary/10 rotate-180" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                
                <h3 class="text-xs font-bold text-primary uppercase tracking-wider mb-2 relative z-10">Pernyataan Visi</h3>
                <p class="text-slate-800 font-semibold italic leading-relaxed relative z-10">
                  "Terwujudnya Desa Jurit Baru yang Mandiri, Sejahtera, dan Berbudaya melalui Tata Kelola Pemerintahan yang Bersih dan Partisipatif."
                </p>
              </div>

              <!-- List Misi -->
              <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Pernyataan Misi</h3>
                <ul class="space-y-3">
                  <li class="flex items-start gap-3 bg-white p-3 rounded-lg border border-slate-100 shadow-sm transition hover:border-primary/30">
                    <span class="flex-shrink-0 flex items-center justify-center w-6 h-6 rounded bg-primary-light text-primary text-xs font-bold">01</span>
                    <p class="text-slate-600 text-sm leading-relaxed mt-0.5">Meningkatkan kualitas pelayanan publik yang transparan dan akuntabel.</p>
                  </li>
                  <li class="flex items-start gap-3 bg-white p-3 rounded-lg border border-slate-100 shadow-sm transition hover:border-primary/30">
                    <span class="flex-shrink-0 flex items-center justify-center w-6 h-6 rounded bg-primary-light text-primary text-xs font-bold">02</span>
                    <p class="text-slate-600 text-sm leading-relaxed mt-0.5">Membangun dan memelihara infrastruktur desa yang memadai.</p>
                  </li>
                  <li class="flex items-start gap-3 bg-white p-3 rounded-lg border border-slate-100 shadow-sm transition hover:border-primary/30">
                    <span class="flex-shrink-0 flex items-center justify-center w-6 h-6 rounded bg-primary-light text-primary text-xs font-bold">03</span>
                    <p class="text-slate-600 text-sm leading-relaxed mt-0.5">Memberdayakan ekonomi kerakyatan melalui pengembangan UMKM desa.</p>
                  </li>
                  <li class="flex items-start gap-3 bg-white p-3 rounded-lg border border-slate-100 shadow-sm transition hover:border-primary/30">
                    <span class="flex-shrink-0 flex items-center justify-center w-6 h-6 rounded bg-primary-light text-primary text-xs font-bold">04</span>
                    <p class="text-slate-600 text-sm leading-relaxed mt-0.5">Meningkatkan kesadaran masyarakat pada pendidikan dan kesehatan.</p>
                  </li>
                </ul>
              </div>
            </div>
          </section>

          <!-- Section KANAN: Struktur Pemerintahan -->
          <section id="pemerintahan" class="flex flex-col h-full">
            <div class="flex items-center gap-3 mb-6">
              <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
              <h2 class="font-heading text-2xl font-bold text-slate-800">Struktur Pemerintahan</h2>
            </div>
            
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex-1 flex flex-col overflow-hidden">
              <div class="bg-slate-100 p-2">
                <img src="https://images.unsplash.com/photo-1577415124269-fc1140a69e91?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Bagan Struktur" class="w-full h-48 object-cover rounded-lg border border-slate-200">
              </div>
              <div class="p-5 flex-1 flex flex-col justify-between space-y-5">
                <p class="text-slate-600 text-sm leading-relaxed text-center">
                  Dipimpin oleh Kepala Desa yang dibantu oleh perangkat desa dan lembaga kemasyarakatan desa guna menciptakan tata kelola yang transparan.
                </p>
                <a href="{{ route('profil.struktur-pemerintahan') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary-dark w-full shadow-md">
                  Lihat Struktur Lengkap 
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
              </div>
            </div>
          </section>

        </div> <!-- End Grid Berdampingan -->

      </div>

      <!-- KANAN: Sidebar Widgets (4 Kolom) -->
      <div class="lg:col-span-4 space-y-6">
        
        <!-- Widget: Informasi Singkat -->
        <div class="bg-primary-light rounded-xl p-6 border border-emerald-100/50 shadow-sm">
          <h3 class="flex items-center gap-2 font-heading font-bold text-slate-800 text-lg mb-5">
            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
            Informasi Singkat Desa
          </h3>
          <ul class="space-y-4 text-sm text-slate-700">
            <li class="flex items-start gap-3">
              <div class="mt-0.5 text-primary"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg></div>
              <div><span class="block text-[11px] text-slate-500 font-medium">Nama Desa</span> <span class="font-medium">Jurit Baru</span></div>
            </li>
            <li class="flex items-start gap-3">
              <div class="mt-0.5 text-primary"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>
              <div><span class="block text-[11px] text-slate-500 font-medium">Kecamatan</span> <span class="font-medium">Pringgasela</span></div>
            </li>
            <li class="flex items-start gap-3">
              <div class="mt-0.5 text-primary"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/></svg></div>
              <div><span class="block text-[11px] text-slate-500 font-medium">Kabupaten</span> <span class="font-medium">Lombok Timur</span></div>
            </li>
            <li class="flex items-start gap-3">
              <div class="mt-0.5 text-primary"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 1.586l-4 4v12.828l4-4V1.586zM3.707 3.293A1 1 0 002 4v10a1 1 0 00.293.707L6 18.414V5.586L3.707 3.293zM17.707 5.293L14 1.586v12.828l2.293 2.293A1 1 0 0018 16V6a1 1 0 00-.293-.707z" clip-rule="evenodd"/></svg></div>
              <div><span class="block text-[11px] text-slate-500 font-medium">Provinsi</span> <span class="font-medium">Nusa Tenggara Barat</span></div>
            </li>
            <li class="flex items-start gap-3">
              <div class="mt-0.5 text-primary"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg></div>
              <div><span class="block text-[11px] text-slate-500 font-medium">Kode Pos</span> <span class="font-medium">83665</span></div>
            </li>
          </ul>
        </div>

        <!-- Widget: Peta Lokasi -->
        <div class="bg-primary-light rounded-xl p-6 border border-emerald-100/50 shadow-sm">
          <h3 class="flex items-center gap-2 font-heading font-bold text-slate-800 text-lg mb-4">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            Peta Lokasi Desa
          </h3>
          <div class="relative rounded-lg overflow-hidden border border-emerald-200 h-40 mb-3">
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Peta Desa" class="w-full h-full object-cover">
            <!-- Pin Marker -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex flex-col items-center">
              <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
              <span class="bg-white text-xs font-semibold px-2 py-0.5 rounded shadow-sm mt-1">Desa Jurit Baru</span>
            </div>
          </div>
          <a href="https://maps.google.com/?q=Kantor+Desa+Jurit+Baru+Pringgasela+Lombok+Timur" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-primary hover:text-primary-dark transition flex items-center gap-1">
            Lihat Peta Lengkap <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>

        <!-- Widget: Kontak Desa -->
        <div class="bg-primary-light rounded-xl p-6 border border-emerald-100/50 shadow-sm">
          <h3 class="flex items-center gap-2 font-heading font-bold text-slate-800 text-lg mb-4">
            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
            Kontak Desa
          </h3>
          <ul class="space-y-4 text-sm text-slate-700">
            <li class="flex items-center gap-3">
              <div class="text-primary"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.036 11.036 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg></div>
              <span>(0725) 123456</span>
            </li>
            <li class="flex items-center gap-3">
              <div class="text-primary"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg></div>
              <span>desajuritbaru@desa.id</span>
            </li>
            <li class="flex items-start gap-3">
              <div class="text-primary mt-1"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>
              <span class="leading-relaxed">Jl. Raya Desa Jurit Baru, Kec. Pringgasela, Kab. Lombok Timur, NTB</span>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
</main>
@endsection