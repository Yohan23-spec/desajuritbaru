<header class="fixed top-0 left-0 right-0 z-50 w-full bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 transition-all duration-300">
  <div class="flex h-20 w-full items-center justify-between px-6 lg:px-16">
    
    <!-- Logo & Identitas Desa (Menyesuaikan Referensi) -->
    <a href="{{ url('/') }}" class="flex items-center gap-3 font-heading font-bold focus-ring" aria-label="Desa Jurit Baru, beranda">
      <img src="https://ui-avatars.com/api/?name=DJ&background=115e59&color=fff&rounded=true" alt="Logo Desa Jurit Baru" class="h-10 w-10 object-cover shadow-sm rounded-full">
      <div>
        <span class="block text-base lg:text-lg tracking-tight leading-tight text-slate-900 font-bold">Profil Desa Jurit Baru</span>
        <span class="block text-[11px] font-medium text-slate-500 tracking-wide">Kec. Pringgasela, Kab. Lombok Timur</span>
      </div>
    </a>

    <!-- Toggle Mobile Menu -->
    <button id="menu-toggle" class="grid h-10 w-10 place-items-center rounded-md border border-slate-200 text-slate-600 lg:hidden focus:outline-none" aria-expanded="false" aria-controls="site-menu">
      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>

    <!-- Navigasi Menu Utama -->
    <nav id="site-menu" class="absolute left-0 right-0 top-20 hidden flex-col bg-white border-b border-slate-100 p-6 shadow-lg lg:static lg:flex lg:flex-row lg:items-center lg:justify-center lg:flex-1 lg:gap-8 lg:border-0 lg:p-0 lg:shadow-none">
      <ul class="flex flex-col gap-4 lg:flex-row lg:items-center lg:gap-8 text-sm font-medium text-slate-700">
        <li><a class="hover:text-primary transition py-1 {{ request()->is('/') ? 'text-primary font-bold border-b-2 border-primary' : '' }}" href="{{ url('/') }}">Beranda</a></li>
        <li><a class="hover:text-primary transition py-1 {{ request()->is('profil*') ? 'text-primary font-bold border-b-2 border-primary' : '' }}" href="{{ url('/profil') }}">Profil Desa</a></li>
        <li><a class="hover:text-primary transition py-1 {{ request()->is('potensi*') ? 'text-primary font-bold border-b-2 border-primary' : '' }}" href="{{ url('/potensi') }}">Potensi Desa</a></li>
        <li><a class="hover:text-primary transition py-1 {{ request()->is('berita*') ? 'text-primary font-bold border-b-2 border-primary' : '' }}" href="{{ url('/berita') }}">Berita</a></li>
        <li><a class="hover:text-primary transition py-1 {{ request()->is('kontak*') ? 'text-primary font-bold border-b-2 border-primary' : '' }}" href="{{ url('/kontak') }}">Kontak</a></li>
      </ul>
    </nav>

    <!-- Tombol Pencarian & Layanan Online (Kanan) -->
    <div class="hidden lg:flex items-center gap-4">
      <button class="text-slate-600 hover:text-primary transition p-2.5 bg-slate-100 hover:bg-slate-200 rounded-full" aria-label="Cari">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>

      @auth
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-dark shadow-sm">
          Dashboard Admin
        </a>
      @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-dark shadow-sm">
          Login Admin
        </a>
      @endauth
    </div>
  </div>
</header>

<script>
  const toggle = document.querySelector("#menu-toggle");
  const menu = document.querySelector("#site-menu");
  if(toggle && menu) { toggle.addEventListener("click", () => menu.classList.toggle("hidden")); }
</script>