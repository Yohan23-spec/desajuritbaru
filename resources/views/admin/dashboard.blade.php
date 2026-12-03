@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page-title', 'Dashboard Panel Admin')

@section('content')
<div class="space-y-6">

    <!-- Card Banner Selamat Datang -->
    <div class="bg-gradient-to-r from-[#14532D] to-emerald-800 rounded-3xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="bg-white/20 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider text-emerald-100">Sistem Informasi Desa</span>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold mt-3">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="text-emerald-100 mt-2 text-sm leading-relaxed">
                Panel ini terhubung langsung dengan website publik Desa Jurit Baru. Pilih modul di bawah ini untuk mulai mengelola informasi desa.
            </p>
        </div>
    </div>

    <!-- Grid Ringkasan Modul Konten -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Modul Profil Desa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#14532D] flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="font-heading font-bold text-slate-800 text-lg">Profil Desa</h3>
                <p class="text-xs text-slate-500 mt-1">Kelola sejarah, visi misi, dan struktur perangkat desa.</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                <span class="text-xs font-semibold text-emerald-700">Aktif</span>
                <a href="#" class="text-xs font-bold text-[#14532D] hover:underline">Kelola &rarr;</a>
            </div>
        </div>

        <!-- Modul Berita & Agenda (DISEBAHKAN TAUTAN AKTIF) -->
        <div class="bg-[#14532D]/5 p-5 rounded-2xl border border-emerald-300 shadow-sm flex flex-col justify-between transition">
            <div>
                <div class="w-10 h-10 rounded-xl bg-[#14532D] text-white flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <h3 class="font-heading font-bold text-slate-800 text-lg">Berita & Agenda</h3>
                <p class="text-xs text-slate-500 mt-1">Tulis dan publikasikan pengumuman serta kabar desa.</p>
            </div>
            <div class="mt-4 pt-3 border-t border-emerald-200 flex justify-between items-center">
                <span class="text-xs font-semibold text-emerald-800">Modul Aktif</span>
                <a href="{{ route('admin.berita.index') }}" class="text-xs font-bold text-[#14532D] hover:underline">Kelola &rarr;</a>
            </div>
        </div>

        <!-- Modul Potensi Desa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <h3 class="font-heading font-bold text-slate-800 text-lg">Potensi Desa</h3>
                <p class="text-xs text-slate-500 mt-1">Update sektor pertanian, wisata, dan produk UMKM.</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                <span class="text-xs font-semibold text-slate-500">4 Kategori</span>
                <a href="#" class="text-xs font-bold text-[#14532D] hover:underline">Kelola &rarr;</a>
            </div>
        </div>

        <!-- Modul Transparansi -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="font-heading font-bold text-slate-800 text-lg">Transparansi</h3>
                <p class="text-xs text-slate-500 mt-1">Unggah laporan keuangan APBDes dan dokumen publik.</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                <span class="text-xs font-semibold text-slate-500">Dokumen</span>
                <a href="#" class="text-xs font-bold text-[#14532D] hover:underline">Unggah &rarr;</a>
            </div>
        </div>

    </div>
</div>
@endsection