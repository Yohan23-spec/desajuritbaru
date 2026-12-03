@extends('layouts.app')

@section('title', 'Wilayah & Geografis | Desa Jurit Baru')
@section('description', 'Informasi mengenai luas wilayah, batas-batas administratif, dan kondisi geografis Desa Jurit Baru.')

@section('content')
<main id="konten" class="bg-white pb-20">
  
  <!-- Banner Header Halaman -->
  @include('components.page-banner', [
      'title' => 'Wilayah & Geografis',
      'subtitle' => 'Informasi lengkap mengenai luas wilayah, letak, dan kondisi topografi Desa Jurit Baru.',
      'breadcrumb' => 'Wilayah & Geografis'
  ])

  <div class="w-full px-4 sm:px-6 lg:px-8 mt-[-2rem] relative z-20">
    
    <!-- Tab Navigasi Kembali ke Profil -->
    <div class="bg-white rounded-xl shadow-md border border-slate-100 p-2 flex overflow-x-auto mb-10">
      <a href="{{ route('profil') }}" class="whitespace-nowrap px-4 py-3 rounded-lg text-slate-600 text-sm font-medium flex items-center justify-center gap-2 transition hover:bg-slate-50 hover:text-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Profil Desa
      </a>
    </div>

    <!-- Area Konten Utama: 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      
      <!-- KIRI: Konten Utama (8 Kolom) -->
      <div class="lg:col-span-8 space-y-12">
        
        <!-- Section: Kondisi Geografis & Topografi -->
        <section id="kondisi-geografis">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-1.5 h-6 bg-primary rounded-full"></div>
            <h2 class="font-heading text-2xl font-bold text-slate-800">Kondisi Geografis & Topografi</h2>
          </div>
          
          <img src="https://images.unsplash.com/photo-1598020610996-339c031ecdb6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Lanskap Desa" class="w-full h-72 object-cover rounded-xl shadow-sm mb-6">
          
          <div class="space-y-4 text-slate-600 text-sm leading-relaxed">
            <p>Desa Jurit Baru terletak di kawasan yang memiliki kondisi geografis berbukit dan dataran tinggi, khas wilayah kaki Gunung Rinjani. Hal ini membuat Desa Jurit Baru memiliki iklim tropis dengan suhu yang sejuk dan curah hujan yang cukup tinggi, sehingga sangat mendukung sektor pertanian dan perkebunan.</p>
            <p>Sebagian besar wilayah desa diperuntukkan sebagai lahan persawahan, kebun campuran, dan area pemukiman warga yang ditata selaras dengan kondisi alam sekitar.</p>
          </div>
        </section>

        <!-- Section: Luas Wilayah -->
        <section id="luas-wilayah" class="pt-6 border-t border-slate-100">
          <div class="flex items-center gap-3 mb-6">
            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
            <h2 class="font-heading text-2xl font-bold text-slate-800">Luas dan Tata Guna Lahan</h2>
          </div>
          <p class="text-slate-600 text-sm mb-5">Total luas wilayah Desa Jurit Baru adalah <strong>524 Hektar</strong>, dengan pembagian tata guna lahan sebagai berikut:</p>
          
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl flex items-center justify-between">
              <span class="text-sm font-medium text-slate-600">Tanah Sawah</span>
              <span class="text-lg font-bold text-primary">315 Ha</span>
            </div>
            <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl flex items-center justify-between">
              <span class="text-sm font-medium text-slate-600">Pemukiman</span>
              <span class="text-lg font-bold text-primary">85 Ha</span>
            </div>
            <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl flex items-center justify-between">
              <span class="text-sm font-medium text-slate-600">Kebun / Ladang</span>
              <span class="text-lg font-bold text-primary">100 Ha</span>
            </div>
            <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl flex items-center justify-between">
              <span class="text-sm font-medium text-slate-600">Fasilitas Umum & Lainnya</span>
              <span class="text-lg font-bold text-primary">24 Ha</span>
            </div>
          </div>
        </section>

        <!-- Section: Batas Wilayah -->
        <section id="batas-wilayah" class="pt-6 border-t border-slate-100">
          <div class="flex items-center gap-3 mb-6">
            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <h2 class="font-heading text-2xl font-bold text-slate-800">Batas Wilayah Administratif</h2>
          </div>
          
          <div class="bg-primary-light rounded-xl p-6 border border-emerald-100/50 relative overflow-hidden">
             <!-- Aksesori Visual Background -->
            <svg class="absolute -bottom-10 -right-10 w-40 h-40 text-emerald-100/40" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/></svg>
            
            <ul class="relative z-10 space-y-5 text-sm text-slate-700">
              <li class="flex items-start gap-3">
                <div class="mt-0.5 px-2 py-1 bg-white shadow-sm border border-slate-100 rounded text-xs font-bold text-slate-500 w-16 text-center">UTARA</div>
                <div class="flex-1 mt-1 font-medium text-slate-800 border-b border-emerald-200/50 pb-2">Berbatasan dengan Desa Jurit</div>
              </li>
              <li class="flex items-start gap-3">
                <div class="mt-0.5 px-2 py-1 bg-white shadow-sm border border-slate-100 rounded text-xs font-bold text-slate-500 w-16 text-center">TIMUR</div>
                <div class="flex-1 mt-1 font-medium text-slate-800 border-b border-emerald-200/50 pb-2">Berbatasan dengan Kecamatan Wanasaba</div>
              </li>
              <li class="flex items-start gap-3">
                <div class="mt-0.5 px-2 py-1 bg-white shadow-sm border border-slate-100 rounded text-xs font-bold text-slate-500 w-16 text-center">SELATAN</div>
                <div class="flex-1 mt-1 font-medium text-slate-800 border-b border-emerald-200/50 pb-2">Berbatasan dengan Desa Pengadangan Barat</div>
              </li>
              <li class="flex items-start gap-3">
                <div class="mt-0.5 px-2 py-1 bg-white shadow-sm border border-slate-100 rounded text-xs font-bold text-slate-500 w-16 text-center">BARAT</div>
                <div class="flex-1 mt-1 font-medium text-slate-800">Berbatasan dengan Desa Rempung</div>
              </li>
            </ul>
          </div>
        </section>

      </div>

      <!-- KANAN: Sidebar Widgets (4 Kolom) - Mengambil dari Profil -->
      <div class="lg:col-span-4 space-y-6">
        
        <!-- Widget: Peta Lokasi -->
        <div class="bg-primary-light rounded-xl p-6 border border-emerald-100/50 shadow-sm">
          <h3 class="flex items-center gap-2 font-heading font-bold text-slate-800 text-lg mb-4">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            Peta Lokasi Desa
          </h3>
          <div class="relative rounded-lg overflow-hidden border border-emerald-200 h-64 mb-3">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31561.433434685125!2d116.48624125!3d-8.58784385!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dcc4e5d6d7a2245%3A0x6b14ea7cb81352d1!2sKantor%20Desa%20Jurit%20Baru!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <a href="https://maps.google.com/?q=Kantor+Desa+Jurit+Baru+Pringgasela+Lombok+Timur" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-primary hover:text-primary-dark transition flex items-center gap-1 mt-3">
            Buka di Google Maps <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>

      </div>
    </div>
  </div>
</main>
@endsection