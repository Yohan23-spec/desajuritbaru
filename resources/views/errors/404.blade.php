@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan | Desa Jurit Baru')

@section('content')
<main id="konten" class="min-h-[60vh] flex items-center justify-center py-20 px-4">
  <div class="max-w-md w-full text-center space-y-6">
    <!-- Badge Kode Error -->
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-50 text-[#14532D] font-heading font-extrabold text-2xl shadow-inner border border-emerald-100">
      404
    </div>

    <!-- Teks Peringatan -->
    <div class="space-y-2">
      <h1 class="font-heading text-3xl font-bold text-slate-900">Halaman Tidak Ditemukan</h1>
      <p class="text-slate-600 text-sm leading-relaxed">
        Maaf, halaman yang Anda cari tidak tersedia, telah dipindahkan, atau alamat URL yang Anda masukkan salah.
      </p>
    </div>

    <!-- Tombol Aksi Kembali -->
    <div class="pt-4 flex flex-col sm:flex-row gap-3 justify-center">
      <a href="{{ url('/') }}" class="button-primary justify-center shadow-md">
        &larr; Kembali ke Beranda
      </a>
      <a href="{{ url('/kontak') }}" class="button-secondary justify-center">
        Hubungi Bantuan
      </a>
    </div>
  </div>
</main>
@endsection