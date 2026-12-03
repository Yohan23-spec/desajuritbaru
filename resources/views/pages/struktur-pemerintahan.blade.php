@extends('layouts.app')

@section('title', 'Struktur Pemerintahan | Desa Jurit Baru')
@section('description', 'Struktur organisasi dan aparatur pemerintah Desa Jurit Baru, Kecamatan Pringgasela.')

@section('content')
<!-- Tambahkan Swiper CSS khusus halaman ini -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<main id="konten" class="bg-white pb-20">
  
  <!-- Banner Header Halaman -->
  @include('components.page-banner', [
      'title' => 'Struktur Pemerintahan',
      'subtitle' => 'Mengenal jajaran aparatur pemerintah Desa Jurit Baru yang melayani masyarakat.',
      'breadcrumb' => 'Profil Desa / Struktur Pemerintahan'
  ])

  <div class="w-full px-4 sm:px-6 lg:px-8 mt-10 relative z-20">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      
      <!-- KIRI: Konten Utama (8 Kolom) -->
      <div class="lg:col-span-8 space-y-10">
        
        <div class="flex items-center gap-3">
          <div class="w-1.5 h-6 bg-primary rounded-full"></div>
          <h2 class="font-heading text-2xl font-bold text-slate-800">Aparatur Desa Jurit Baru</h2>
        </div>
        
        <p class="text-slate-600 text-sm leading-relaxed -mt-4">
          Pemerintahan Desa Jurit Baru dipimpin oleh seorang Kepala Desa yang dibantu oleh Sekretaris Desa, Kepala-kepala Urusan (Kaur), Kepala Seksi (Kasi), dan Kepala Dusun (Kadus). Geser kartu di bawah ini untuk melihat struktur lengkapnya.
        </p>

        <!-- Slider Struktur Pemerintahan -->
        <div class="swiper aparaturSwiper pb-12 pt-4">
            <div class="swiper-wrapper">
                
                <!-- Data Dummy Aparatur -->
                @php
                    $aparatur = [
                        ['nama' => 'Ahmad Syafi\'i', 'jabatan' => 'Kepala Desa', 'foto' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'tugas' => 'Menyelenggarakan Pemerintahan Desa, melaksanakan Pembangunan Desa, pembinaan kemasyarakatan Desa, dan pemberdayaan masyarakat Desa.'],
                        ['nama' => 'Siti Aminah, S.E.', 'jabatan' => 'Sekretaris Desa', 'foto' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'tugas' => 'Membantu Kepala Desa dalam bidang administrasi pemerintahan serta mengoordinasikan urusan teknis lainnya.'],
                        ['nama' => 'Budi Santoso', 'jabatan' => 'Kaur Keuangan', 'foto' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'tugas' => 'Melaksanakan urusan keuangan seperti pengurusan administrasi keuangan, administrasi sumber-sumber pendapatan dan pengeluaran.'],
                        ['nama' => 'Rina Marlina', 'jabatan' => 'Kasi Pelayanan', 'foto' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'tugas' => 'Melaksanakan penyuluhan dan motivasi terhadap pelaksanaan hak dan kewajiban masyarakat, serta meningkatkan upaya partisipasi masyarakat.'],
                        ['nama' => 'Herman Pelani', 'jabatan' => 'Kasi Kesejahteraan', 'foto' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'tugas' => 'Melaksanakan pembangunan sarana prasarana perdesaan, pembangunan bidang pendidikan, kesehatan, dan bina budaya.'],
                    ];
                @endphp

                @foreach($aparatur as $person)
                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden h-full flex flex-col group transition duration-300 hover:shadow-xl hover:border-primary-light">
                        <!-- Foto Bagian Atas -->
                        <div class="relative h-64 overflow-hidden bg-slate-100">
                            <img src="{{ $person['foto'] }}" alt="{{ $person['nama'] }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="font-heading font-bold text-lg leading-tight">{{ $person['nama'] }}</h3>
                                <p class="text-primary-light text-sm font-medium">{{ $person['jabatan'] }}</p>
                            </div>
                        </div>
                        <!-- Bagian Detail Tugas (Bawah) -->
                        <div class="p-5 flex-grow bg-slate-50 flex flex-col justify-between">
                            <div>
                                <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mb-2">Detail Tugas / Fungsi</div>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $person['tugas'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Navigasi Slider -->
            <div class="swiper-pagination"></div>
            <div class="flex justify-center gap-4 mt-8">
                <button class="swiper-btn-prev w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button class="swiper-btn-next w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-slate-100 flex justify-between items-center">
            <a href="{{ route('profil') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Profil Desa
            </a>
        </div>
      </div>

      <!-- KANAN: Sidebar Widgets (4 Kolom - Disamakan dengan layout profil) -->
      <div class="lg:col-span-4 space-y-6">
        
        <!-- Widget: Navigasi Cepat -->
        <div class="bg-primary-light rounded-xl p-6 border border-emerald-100/50 shadow-sm">
          <h3 class="flex items-center gap-2 font-heading font-bold text-slate-800 text-lg mb-4">
            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
            Profil Desa
          </h3>
          <div class="flex flex-col space-y-2">
            <a href="{{ route('profil') }}#tentang" class="text-sm text-slate-600 hover:text-primary py-2 border-b border-slate-200 transition">Tentang Desa</a>
            <a href="{{ route('profil') }}#sejarah" class="text-sm text-slate-600 hover:text-primary py-2 border-b border-slate-200 transition">Sejarah Singkat</a>
            <a href="{{ route('profil') }}#visimisi" class="text-sm text-slate-600 hover:text-primary py-2 border-b border-slate-200 transition">Visi & Misi</a>
            <a href="{{ route('profil.struktur-pemerintahan') }}" class="text-sm font-semibold text-primary py-2 border-b border-slate-200 transition flex items-center justify-between">Struktur Pemerintahan <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg></a>
            <a href="{{ route('profil') }}#geografis" class="text-sm text-slate-600 hover:text-primary py-2 transition">Wilayah & Geografis</a>
          </div>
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
          </ul>
        </div>

      </div>
    </div>
  </div>
</main>

<!-- Script Swiper.js khusus halaman ini -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var swiper = new Swiper(".aparaturSwiper", {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true, // Mengaktifkan efek loop (berulang)
      grabCursor: true, // Ubah kursor jadi tangan saat di-hover
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".swiper-btn-next",
        prevEl: ".swiper-btn-prev",
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        // Ketika layar >= 640px
        640: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        // Ketika layar >= 1024px
        1024: {
          slidesPerView: 3,
          spaceBetween: 30,
        },
      },
    });
  });
</script>

<style>
  /* Kustomisasi indikator navigasi (titik-titik di bawah) dengan warna primary */
  .swiper-pagination-bullet-active {
    background-color: #115e59 !important; /* warna primary */
  }
</style>
@endsection