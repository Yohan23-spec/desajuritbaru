@extends('layouts.app')

@section('title', $item['title'] . ' | Potensi Jurit Baru')
@section('description', $item['short_desc'])

@section('content')
<main id="konten">
  @include('components.page-banner', [
      'title' => $item['title'],
      'subtitle' => $item['short_desc'],
      'breadcrumb' => 'Potensi / ' . $item['category']
  ])

  <!-- UPDATE: Mengganti max-w-5xl mx-auto menjadi w-full -->
  <section class="w-full px-4 py-16 sm:px-8 lg:px-12">
    <a href="{{ url('/potensi') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#14532D] hover:text-[#F97316] mb-8 transition-colors">
      &larr; Kembali ke Semua Potensi
    </a>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-lg overflow-hidden">
      <!-- Gambar Sampul -->
      <div class="relative h-[350px] sm:h-[450px] w-full">
        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
        <div class="absolute top-6 left-6">
          <span class="bg-[#14532D] text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-md">
            {{ $item['category'] }}
          </span>
        </div>
      </div>

      <!-- Detail Konten -->
      <div class="p-8 sm:p-12 space-y-8">
        <div>
          <h2 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900">Deskripsi Lengkap</h2>
          <p class="mt-4 text-slate-600 leading-relaxed text-base sm:text-lg">
            {{ $item['description'] }}
          </p>
        </div>

        <hr class="border-slate-100" />

        <!-- Informasi Kontak & Lokasi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-2xl border border-slate-100">
          <div class="flex items-start gap-4">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-[#14532D]">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
              <p class="text-xs font-semibold text-slate-500 uppercase">Lokasi</p>
              <p class="font-bold text-slate-800 text-sm mt-0.5">{{ $item['location'] }}</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-orange-100 text-[#F97316]">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h32a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 6h18m-9 6h9"/></svg>
            </div>
            <div>
              <p class="text-xs font-semibold text-slate-500 uppercase">Narahubung / Pengelola</p>
              <p class="font-bold text-slate-800 text-sm mt-0.5">{{ $item['contact'] }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
@endsectionz