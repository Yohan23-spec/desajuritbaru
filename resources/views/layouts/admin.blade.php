<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') | Desa Jurit Baru</title>
    
    <!-- Google Fonts & Tailwind -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>
<body class="bg-slate-100 font-body min-h-screen flex text-slate-800">

    <!-- SIDEBAR ADMIN -->
    <aside class="w-64 bg-[#14532D] text-white flex-shrink-0 min-h-screen hidden md:flex flex-col justify-between shadow-lg">
        <div>
            <!-- Logo & Title -->
            <div class="p-6 border-b border-emerald-800/80 flex items-center gap-3">
                <div class="grid h-10 w-10 place-items-center rounded-full bg-white text-[#14532D] font-bold font-heading">
                    JB
                </div>
                <div>
                    <h1 class="font-heading font-bold text-lg leading-tight">Jurit Baru</h1>
                    <p class="text-xs text-emerald-200">Panel Kelola Desa</p>
                </div>
            </div>

            <!-- Navigasi Modul Admin -->
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-800 text-white font-semibold shadow-inner' : 'text-emerald-100 hover:bg-emerald-800/50 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard Utama
                </a>

                <a href="#" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm text-emerald-100 hover:bg-emerald-800/50 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Profil Desa
                </a>

                <!-- PEMBARUAN: Tautan Berita & Agenda Resmi -->
                <a href="{{ route('admin.berita.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.berita.*') ? 'bg-emerald-800 text-white font-semibold shadow-inner' : 'text-emerald-100 hover:bg-emerald-800/50 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Berita & Agenda
                </a>

                <a href="#" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm text-emerald-100 hover:bg-emerald-800/50 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    Potensi Desa
                </a>

                <a href="#" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm text-emerald-100 hover:bg-emerald-800/50 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Transparansi
                </a>
            </nav>
        </div>

        <!-- Tombol Logout di Bawah Sidebar -->
        <div class="p-4 border-t border-emerald-800/80">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-600/90 hover:bg-red-600 text-white text-sm font-semibold py-2.5 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- TOPBAR -->
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-4">
                <h2 class="font-heading font-bold text-lg text-slate-800">@yield('page-title', 'Dashboard')</h2>
            </div>

            <div class="flex items-center gap-4">
                <!-- TAUTAN PENGHUBUNG KE WEB UTAMA PUBLIK -->
                <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-semibold bg-emerald-50 text-[#14532D] border border-emerald-200 hover:bg-emerald-100 px-3.5 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Situs Utama
                </a>

                <div class="h-6 w-px bg-slate-200"></div>

                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#14532D] text-white font-bold flex items-center justify-center text-xs">
                        A
                    </div>
                    <span class="text-sm font-semibold text-slate-700 hidden sm:inline">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- MAIN BODY CONTENT -->
        <main class="p-6 sm:p-8 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>