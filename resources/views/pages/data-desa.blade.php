@extends('layouts.app')

@section('title', 'Data Desa | Desa Jurit Baru')
@section('description', 'Statistik kependudukan, demografi, dan profil data Desa Jurit Baru.')

@section('content')
<main id="konten">
  <!-- Banner Header Halaman -->
  @include('components.page-banner', [
      'title' => 'Data & Demografi Desa',
      'subtitle' => 'Ringkasan statistik kependudukan dan profil demografi Desa Jurit Baru.',
      'breadcrumb' => 'Data Desa'
  ])

  <!-- SECTION 1: RINGKASAN STATISTIK PENDUDUK -->
  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      
      <!-- Total Penduduk -->
      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-[#14532D]">
          <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <div>
          <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Penduduk</p>
          <p class="font-heading text-3xl font-bold text-slate-900 mt-1">3.450</p>
          <p class="text-xs text-emerald-700 font-medium mt-0.5">Jiwa Terdata</p>
        </div>
      </div>

      <!-- Laki-laki -->
      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-700">
          <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <div>
          <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Laki-Laki</p>
          <p class="font-heading text-3xl font-bold text-slate-900 mt-1">1.710</p>
          <p class="text-xs text-blue-700 font-medium mt-0.5">49.5% dari Total</p>
        </div>
      </div>

      <!-- Perempuan -->
      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-pink-50 text-pink-700">
          <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <div>
          <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Perempuan</p>
          <p class="font-heading text-3xl font-bold text-slate-900 mt-1">1.740</p>
          <p class="text-xs text-pink-700 font-medium mt-0.5">50.5% dari Total</p>
        </div>
      </div>

      <!-- Kepala Keluarga -->
      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-orange-50 text-orange-600">
          <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        </div>
        <div>
          <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Kepala Keluarga</p>
          <p class="font-heading text-3xl font-bold text-slate-900 mt-1">980</p>
          <p class="text-xs text-orange-600 font-medium mt-0.5">KK Terdaftar</p>
        </div>
      </div>

    </div>
  </section>

  <!-- SECTION 2: DISTRIBUSI PEKERJAAN & KELOMPOK UMUR -->
  <section class="bg-slate-100 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
      
      <!-- Card Mata Pencaharian -->
      <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <h3 class="font-heading text-2xl font-bold text-slate-900">Mata Pencaharian Utama</h3>
        
        <div class="space-y-4">
          <div>
            <div class="flex justify-between text-sm font-semibold mb-1">
              <span class="text-slate-700">Pertanian & Perkebunan</span>
              <span class="text-[#14532D]">60%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3">
              <div class="bg-[#14532D] h-3 rounded-full" style="width: 60%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between text-sm font-semibold mb-1">
              <span class="text-slate-700">Peternakan</span>
              <span class="text-[#14532D]">15%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3">
              <div class="bg-emerald-600 h-3 rounded-full" style="width: 15%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between text-sm font-semibold mb-1">
              <span class="text-slate-700">UMKM / Perdagangan</span>
              <span class="text-[#14532D]">15%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3">
              <div class="bg-[#F97316] h-3 rounded-full" style="width: 15%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between text-sm font-semibold mb-1">
              <span class="text-slate-700">Jasa, PNS, & Lainnya</span>
              <span class="text-[#14532D]">10%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3">
              <div class="bg-slate-400 h-3 rounded-full" style="width: 10%"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card Kelompok Usia -->
      <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <h3 class="font-heading text-2xl font-bold text-slate-900">Kelompok Umur</h3>
        
        <div class="grid grid-cols-2 gap-4">
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
            <p class="text-xs text-slate-500 font-medium">Usia Anak (0-14 Thn)</p>
            <p class="font-heading text-xl font-bold text-slate-900 mt-1">720 Jiwa</p>
          </div>
          <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
            <p class="text-xs text-emerald-800 font-medium">Usia Produktif (15-59 Thn)</p>
            <p class="font-heading text-xl font-bold text-[#14532D] mt-1">2.250 Jiwa</p>
          </div>
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
            <p class="text-xs text-slate-500 font-medium">Usia Lansia (60+ Thn)</p>
            <p class="font-heading text-xl font-bold text-slate-900 mt-1">480 Jiwa</p>
          </div>
          <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-100">
            <p class="text-xs text-orange-800 font-medium">Kategori Khusus</p>
            <p class="font-heading text-xl font-bold text-[#F97316] mt-1">Verified</p>
          </div>
        </div>

        <p class="text-xs text-slate-500 leading-relaxed italic pt-2">
          *Catatan: Data demografi bersumber dari rekapan awal Laporan Profil Desa Desember 2023. Data resmi terintegrasi database akan diperbarui secara periodik.
        </p>
      </div>

    </div>
  </section>
</main>
@endsection