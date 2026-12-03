<footer class="bg-[#064e3b] text-white pt-16 pb-8 w-full mt-auto border-t-[6px] border-amber-500">
  <div class="w-full px-6 lg:px-16 mx-auto max-w-7xl">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
      
      <!-- Kolom 1: Profil Desa & Kontak -->
      <div class="space-y-5">
        <a href="{{ url('/') }}" class="flex items-center gap-3 font-heading font-bold">
          <img src="https://ui-avatars.com/api/?name=DJ&background=eab308&color=fff&rounded=true" alt="Logo" class="h-10 w-10">
          <div>
            <span class="block text-lg tracking-tight leading-none mb-0.5">Desa Jurit Baru</span>
            <span class="block text-[10px] font-normal text-emerald-200 tracking-wider">Website Resmi Pemerintah Desa</span>
          </div>
        </a>
        <ul class="space-y-3 text-sm text-emerald-100">
          <li class="flex items-start gap-2">
            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
            <span>Jl. Raya Desa Jurit Baru, Kec. Pringgasela, Kab. Lombok Timur, NTB</span>
          </li>
          <li class="flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.036 11.036 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
            <span>(0376) 123456</span>
          </li>
          <li class="flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
            <span>desajuritbaru@desa.id</span>
          </li>
        </ul>
      </div>

      <!-- Kolom 2: Menu Cepat -->
      <div>
        <h4 class="text-amber-400 font-heading font-bold text-base mb-5">Menu Cepat</h4>
        <ul class="space-y-2.5 text-sm text-emerald-100 flex flex-col">
          <li><a href="{{ url('/') }}" class="hover:text-white transition">Beranda</a></li>
          <li><a href="{{ url('/profil') }}" class="hover:text-white transition">Profil Desa</a></li>
          <li><a href="{{ url('/potensi') }}" class="hover:text-white transition">Potensi Desa</a></li>
          <li><a href="{{ url('/berita') }}" class="hover:text-white transition">Berita & Kegiatan</a></li>
          <li><a href="{{ url('/transparansi') }}" class="hover:text-white transition">Layanan</a></li>
          <li><a href="{{ url('/kontak') }}" class="hover:text-white transition">Kontak</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Layanan Desa -->
      <div>
        <h4 class="text-amber-400 font-heading font-bold text-base mb-5">Layanan</h4>
        <ul class="space-y-2.5 text-sm text-emerald-100 flex flex-col">
          <li><a href="#" class="hover:text-white transition">Surat Keterangan</a></li>
          <li><a href="#" class="hover:text-white transition">Surat Domisili</a></li>
          <li><a href="#" class="hover:text-white transition">Surat Usaha</a></li>
          <li><a href="#" class="hover:text-white transition">Pengaduan Masyarakat</a></li>
          <li><a href="{{ route('login') }}" class="hover:text-white transition">Layanan Online</a></li>
        </ul>
      </div>

      <!-- Kolom 4: Media Sosial & Motto -->
      <div class="space-y-6">
        <div>
          <h4 class="text-amber-400 font-heading font-bold text-base mb-5">Ikuti Kami</h4>
          <div class="flex gap-3 text-emerald-100">
            <a href="#" class="w-8 h-8 rounded-full bg-emerald-800 flex items-center justify-center hover:bg-emerald-700 hover:text-white transition" aria-label="Facebook"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
            <a href="#" class="w-8 h-8 rounded-full bg-emerald-800 flex items-center justify-center hover:bg-emerald-700 hover:text-white transition" aria-label="Instagram"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
          </div>
        </div>
        <div class="pt-2">
          <p class="font-handwriting text-2xl text-emerald-200 transform -rotate-2">
            Desa Maju, Masyarakat Sejahtera
          </p>
        </div>
      </div>

    </div>

    <!-- Copyright -->
    <div class="border-t border-emerald-800 pt-6 mt-6 flex flex-col md:flex-row justify-between items-center text-xs text-emerald-300 gap-3 text-center md:text-left">
      <p>&copy; 2026 Desa Jurit Baru. Semua hak dilindungi.</p>
    </div>
  </div>
</footer>