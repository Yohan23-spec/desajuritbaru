@extends('layouts.app')
@section('title', 'Kontak | Desa Jurit Baru')

@section('content')
<main id="konten">
  @include('components.page-banner', [
      'title' => 'Hubungi Kami',
      'subtitle' => 'Punya pertanyaan atau masukan? Kami siap melayani warga dan publik.',
      'breadcrumb' => 'Kontak'
  ])

  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      <!-- Info & Map -->
      <div class="space-y-8">
        <div class="bg-[#14532D] text-white p-8 rounded-3xl shadow-md">
          <h2 class="font-heading text-2xl font-bold mb-6">Informasi Kontak</h2>
          <ul class="space-y-4">
            <li class="flex items-start gap-4">
              <div class="mt-1"><svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
              <div><p class="font-bold text-sm text-emerald-100">Alamat Kantor</p><p class="text-sm">Jl. Raya Pringgasela - Jurit Baru, Kab. Lombok Timur, NTB.</p></div>
            </li>
            <li class="flex items-start gap-4">
              <div class="mt-1"><svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h32a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 6h18m-9 6h9"/></svg></div>
              <div><p class="font-bold text-sm text-emerald-100">Telepon / WhatsApp</p><p class="text-sm">+62 812-3456-7890</p></div>
            </li>
          </ul>
        </div>
        <!-- Peta Dummy -->
        <div class="bg-slate-200 w-full h-64 rounded-3xl overflow-hidden flex items-center justify-center text-slate-500 font-semibold shadow-inner border border-slate-300">
          [ Area Sematan Google Maps ]
        </div>
      </div>

      <!-- Form Kontak -->
      <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="font-heading text-2xl font-bold text-slate-900 mb-6">Kirim Pesan</h2>
        <form action="#" class="space-y-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] focus:ring-2 focus:ring-[#14532D]/20 outline-none transition" placeholder="Masukkan nama...">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Email / WhatsApp</label>
            <input type="text" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] focus:ring-2 focus:ring-[#14532D]/20 outline-none transition" placeholder="Kontak yang dapat dihubungi...">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Pesan</label>
            <textarea rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#14532D] focus:ring-2 focus:ring-[#14532D]/20 outline-none transition" placeholder="Tuliskan pesan Anda di sini..."></textarea>
          </div>
          <button type="button" class="button-primary w-full">Kirim Pesan Sekarang</button>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection