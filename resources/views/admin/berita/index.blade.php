@extends('layouts.admin')
@section('title', 'Kelola Berita')
@section('page-title', 'Manajemen Berita & Agenda')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold font-heading text-slate-800">Daftar Publikasi</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola semua berita dan pengumuman desa.</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="bg-[#14532D] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md hover:bg-[#0e3b20] transition">
            + Tulis Berita Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-800 p-4 rounded-xl border border-emerald-200 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-sm border-b border-slate-200">
                    <th class="py-4 px-6 font-semibold">Sampul</th>
                    <th class="py-4 px-6 font-semibold">Judul Berita</th>
                    <th class="py-4 px-6 font-semibold">Kategori</th>
                    <th class="py-4 px-6 font-semibold">Tanggal</th>
                    <th class="py-4 px-6 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($beritas as $berita)
                <tr class="border-b border-slate-100 hover:bg-slate-50">
                    <td class="py-3 px-6">
                        <img src="{{ $berita->image_url }}" alt="Cover" class="w-16 h-12 object-cover rounded-lg border border-slate-200">
                    </td>
                    <td class="py-4 px-6 font-medium text-slate-800">{{ $berita->title }}</td>
                    <td class="py-4 px-6">
                        <span class="bg-emerald-100 text-[#14532D] px-3 py-1 rounded-full text-xs font-bold">{{ $berita->category }}</span>
                    </td>
                    <td class="py-4 px-6 text-slate-500">{{ $berita->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6 text-right flex justify-end gap-3 items-center pt-6">
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="text-blue-600 font-bold hover:underline text-xs">Edit</a>
                        
                        <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 px-6 text-center text-slate-500">Belum ada berita yang diterbitkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection