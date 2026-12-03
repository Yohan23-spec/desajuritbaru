@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('page-title', 'Edit Publikasi Berita')

@section('content')
<div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.berita.index') }}" class="text-sm font-semibold text-slate-500 hover:text-[#14532D]">&larr; Kembali ke Daftar</a>
    </div>

    <!-- Tambahkan enctype untuk mendukung pengunggahan berkas -->
    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Artikel</label>
            <input type="text" name="title" value="{{ old('title', $berita->title) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] focus:ring-2 focus:ring-[#14532D]/20 outline-none transition" placeholder="Contoh: Penyaluran Bantuan Sosial Bulan Ini">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                <select name="category" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] outline-none bg-white">
                    <option value="Berita" {{ $berita->category == 'Berita' ? 'selected' : '' }}>Berita</option>
                    <option value="Pengumuman" {{ $berita->category == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    <option value="Kegiatan" {{ $berita->category == 'Kegiatan' ? 'selected' : '' }}>Kegiatan / Agenda</option>
                </select>
            </div>
            
            <!-- Input File Upload Foto -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Upload Foto Sampul Baru</label>
                @if($berita->image)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ $berita->image_url }}" alt="Foto Sampul" class="w-20 h-14 object-cover rounded-xl border border-slate-200 shadow-sm">
                        <span class="text-xs text-slate-500">Foto saat ini</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-4 py-2 text-slate-700 focus:border-[#14532D] outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#14532D] hover:file:bg-emerald-100">
                <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengganti foto.</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Ringkasan Singkat (Muncul di Halaman Depan)</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] outline-none transition">{{ old('excerpt', $berita->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Isi Konten Lengkap</label>
            <textarea name="content" rows="8" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] outline-none transition">{{ old('content', $berita->content) }}</textarea>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.berita.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">Batal</a>
            <button type="submit" class="bg-[#14532D] text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:bg-[#0e3b20] transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection