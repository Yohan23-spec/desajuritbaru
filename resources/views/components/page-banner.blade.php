@props([
    'title' => 'Judul Halaman',
    'subtitle' => '',
    'breadcrumb' => 'Informasi',
    'motto' => 'Dari Desa<br>Untuk Masa Depan' // Default motto
])

<section class="relative bg-slate-900 pt-32 pb-16 sm:pt-40 sm:pb-24 text-white overflow-hidden shadow-inner">
  <img src="https://images.unsplash.com/photo-1543886550-9a3d76e4ebff?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
       alt="Banner Desa" 
       class="absolute inset-0 w-full h-full object-cover opacity-60">
  <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/60 to-transparent"></div>

  <div class="relative z-10 w-full px-6 lg:px-8 flex flex-col md:flex-row justify-between items-end gap-6">
    <div class="max-w-2xl text-left">
      <nav class="mb-4 flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-300">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
        <a href="{{ url('/') }}" class="hover:text-white transition-colors">Beranda</a>
        <span>›</span>
        <span class="text-white">{{ $breadcrumb }}</span>
      </nav>

      <h1 class="font-heading text-4xl sm:text-5xl font-bold tracking-tight text-white mb-3">
        {{ $title }}
      </h1>
      
      @if($subtitle)
        <p class="text-sm sm:text-base text-slate-200 leading-relaxed max-w-xl">
          {{ $subtitle }}
        </p>
      @endif
    </div>

    <div class="hidden md:block pb-2">
      <p class="font-handwriting text-4xl md:text-5xl text-white transform -rotate-2">
        {!! $motto !!}
      </p>
    </div>
  </div>
</section>