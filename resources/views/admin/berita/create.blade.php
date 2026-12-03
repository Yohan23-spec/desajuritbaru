@extends('layouts.admin')
@section('title', 'Tulis Berita Baru')
@section('page-title', 'Tulis Publikasi Baru')

@section('content')
<div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.berita.index') }}" class="text-sm font-semibold text-slate-500 hover:text-[#14532D]">&larr; Kembali ke Daftar</a>
    </div>

    <!-- Tampilkan Alert Jika Validasi Gagal -->
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <p class="font-bold mb-1">Gagal Menyimpan Berita:</p>
            <ul class="list-disc list-inside space-y-1 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Artikel</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] focus:ring-2 focus:ring-[#14532D]/20 outline-none transition" placeholder="Contoh: Penyaluran Bantuan Sosial Bulan Ini">
            @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                <select name="category" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] outline-none bg-white">
                    <option value="Berita" {{ old('category') == 'Berita' ? 'selected' : '' }}>Berita</option>
                    <option value="Pengumuman" {{ old('category') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    <option value="Kegiatan" {{ old('category') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan / Agenda</option>
                </select>
                @error('category') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Upload Foto Sampul (Maks. 2MB)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full rounded-xl border border-slate-300 px-4 py-2 text-slate-700 focus:border-[#14532D] outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#14532D] hover:file:bg-emerald-100">
                @error('image') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Ringkasan Singkat (Muncul di Halaman Depan)</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] outline-none transition" placeholder="Tuliskan 1-2 kalimat ringkasan artikel...">{{ old('excerpt') }}</textarea>
            @error('excerpt') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Isi Konten Lengkap</label>
            <textarea name="content" rows="8" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] outline-none transition" placeholder="Tuliskan isi berita secara lengkap di sini...">{{ old('content') }}</textarea>
            @error('content') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" class="bg-[#14532D] text-white px-6 py-3 rounded-xl text-sm font-bold shadow-md hover:bg-[#0e3b20] transition">
                Simpan & Terbitkan Berita
            </button>
        </div>
    </form>
</div>
@endsection