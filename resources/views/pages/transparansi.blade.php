@extends('layouts.app')
@section('title', 'Transparansi | Desa Jurit Baru')

@section('content')
<main id="konten">
  @include('components.page-banner', [
      'title' => 'Transparansi Publik',
      'subtitle' => 'Wujud nyata keterbukaan informasi dan akuntabilitas pengelolaan anggaran desa.',
      'breadcrumb' => 'Transparansi'
  ])

  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 sm:p-12">
      <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
          <h2 class="font-heading text-2xl font-bold text-slate-900">Ringkasan APBDes Tahun Berjalan</h2>
          <p class="text-sm text-slate-500 mt-1">Realisasi per triwulan terakhir.</p>
        </div>
        <span class="inline-block bg-blue-50 text-blue-700 font-bold px-4 py-2 rounded-xl text-sm border border-blue-100">Tahun Anggaran 2026</span>
      </div>

      <!-- Progress Bars -->
      <div class="space-y-8">
        <!-- Pendapatan -->
        <div>
          <div class="flex justify-between text-sm font-bold text-slate-700 mb-2">
            <span>Pendapatan Desa</span>
            <span class="text-[#14532D]">85% Tercapai</span>
          </div>
          <div class="w-full bg-slate-100 rounded-full h-4 overflow-hidden">
            <div class="bg-[#14532D] h-4 rounded-full" style="width: 85%"></div>
          </div>
          <p class="text-xs text-slate-500 mt-2 font-medium">Rp 1.150.000.000 / Rp 1.350.000.000</p>
        </div>

        <!-- Belanja -->
        <div>
          <div class="flex justify-between text-sm font-bold text-slate-700 mb-2">
            <span>Belanja Pembangunan & Operasional</span>
            <span class="text-[#F97316]">60% Terserap</span>
          </div>
          <div class="w-full bg-slate-100 rounded-full h-4 overflow-hidden">
            <div class="bg-[#F97316] h-4 rounded-full" style="width: 60%"></div>
          </div>
          <p class="text-xs text-slate-500 mt-2 font-medium">Rp 810.000.000 / Rp 1.350.000.000</p>
        </div>
      </div>

      <!-- Tabel Unduhan -->
      <div class="mt-16">
        <h3 class="font-heading text-xl font-bold text-slate-900 mb-6">Dokumen Publik</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-slate-500 text-sm border-b border-slate-200">
                <th class="py-4 px-4 font-semibold rounded-tl-xl">Nama Dokumen</th>
                <th class="py-4 px-4 font-semibold">Tahun</th>
                <th class="py-4 px-4 font-semibold rounded-tr-xl text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="text-sm">
              <tr class="border-b border-slate-100 hover:bg-slate-50/50">
                <td class="py-4 px-4 font-medium text-slate-800">Laporan Realisasi APBDes Tahap 1</td>
                <td class="py-4 px-4 text-slate-600">2026</td>
                <td class="py-4 px-4 text-right"><a href="#" class="text-[#14532D] font-bold hover:underline">Unduh PDF</a></td>
              </tr>
              <tr class="border-b border-slate-100 hover:bg-slate-50/50">
                <td class="py-4 px-4 font-medium text-slate-800">Dokumen RKPDes</td>
                <td class="py-4 px-4 text-slate-600">2026</td>
                <td class="py-4 px-4 text-right"><a href="#" class="text-[#14532D] font-bold hover:underline">Unduh PDF</a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection