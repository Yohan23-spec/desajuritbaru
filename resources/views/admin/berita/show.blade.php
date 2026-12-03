@extends('layouts.app')
@section('title', $item->title)

@section('content')
<main id="konten" class="bg-slate-50">
  <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <a href="{{ url('/berita') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#14532D] hover:text-[#F97316] mb-8 transition-colors">
      &larr; Kembali ke Daftar Berita
    </a>

    <article class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
      <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-[300px] md:h-[450px] object-cover">
      
      <div class="p-8 sm:p-12">
        <div class="flex items-center gap-3 mb-6">
          <span class="bg-emerald-100 text-[#14532D] text-xs font-bold px-3 py-1 rounded-full">{{ $item->category }}</span>
          <span class="text-sm text-slate-500">{{ $item->created_at->format('d M Y') }}</span>
        </div>
        
        <h1 class="font-heading text-3xl sm:text-4xl font-bold text-slate-900 leading-tight mb-8">
          {{ $item->title }}
        </h1>
        
        <div class="prose prose-emerald max-w-none prose-p:text-slate-700 prose-p:leading-relaxed prose-p:text-lg">
          <p>{!! nl2br(e($item->content)) !!}</p>
        </div>

        <div class="mt-12 pt-6 border-t border-slate-100 flex items-center gap-4">
          <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center font-bold text-slate-500">
            {{ substr($item->author, 0, 1) }}
          </div>
          <div>
            <p class="text-xs text-slate-500 font-semibold uppercase">Ditulis Oleh</p>
            <p class="font-bold text-slate-900">{{ $item->author }}</p>
          </div>
        </div>
      </div>
    </article>
  </div>
</main>
@endsection