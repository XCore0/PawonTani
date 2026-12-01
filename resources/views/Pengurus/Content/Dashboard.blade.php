@extends('Pengurus.Layout._layout')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

  <!-- ==================== 1. HERO WELCOME BANNER ==================== -->
  <div class="p-6 sm:p-8 rounded-[22px] bg-gradient-to-br from-[#183C23] via-[#24573A] to-[#122E1B] text-white shadow-md relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 w-64 h-64 rounded-full bg-amber-400/15 blur-2xl pointer-events-none"></div>
    <div class="absolute right-1/4 -top-12 w-44 h-44 rounded-full bg-emerald-300/15 blur-xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div class="max-w-2xl space-y-2.5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-400/15 text-amber-200 text-xs font-bold backdrop-blur-xs border border-amber-300/30">
          <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-400"></i>
          <span>{{ $sapaanWaktu }}, {{ $pengurus->nama ?? 'Pengurus' }}</span>
          <span class="text-white/40">•</span>
          <span class="text-emerald-100 font-normal">{{ $kelompok?->nama_kelompok ?? 'Kelompok Tani' }}</span>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
          Pusat Operasional <span class="text-amber-300">Kelompok Tani</span>
        </h1>

        <p class="text-xs sm:text-sm text-emerald-50/90 leading-relaxed font-medium">
          @if ($lahanMenunggu > 0 || ($siklusMenunggu ?? 0) > 0)
            Perhatian: Terdapat
            @if ($lahanMenunggu > 0)
              <span class="font-bold underline text-white">{{ $lahanMenunggu }} petak lahan</span> menunggu verifikasi
            @endif
            @if ($lahanMenunggu > 0 && ($siklusMenunggu ?? 0) > 0)
              dan
            @endif
            @if (($siklusMenunggu ?? 0) > 0)
              <span class="font-bold underline text-white">{{ $siklusMenunggu }} pengajuan pengakhiran siklus</span> menunggu approval
            @endif
            .
          @else
            Pantau perkembangan budidaya tanaman, administrasi anggota, dan aktivitas perawatan harian lahan anggota secara terpadu.
          @endif
        </p>
      </div>

      <!-- Tombol Aksi Cepat -->
      <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center shrink-0">
        <a href="{{ route('pengurus.anggota') }}"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs sm:text-sm font-extrabold shadow-sm hover:shadow-md transition-all">
          <i data-lucide="users" class="w-4 h-4 text-amber-950"></i>
          <span>Kelola Anggota</span>
        </a>
        <a href="{{ route('pengurus.monitoring') }}"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white text-xs sm:text-sm font-bold backdrop-blur-xs transition-all">
          <i data-lucide="activity" class="w-4 h-4 text-amber-300"></i>
          <span>Monitoring Lahan</span>
          @if ($lahanMenunggu > 0 || ($siklusMenunggu ?? 0) > 0)
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
          @endif
        </a>
      </div>
    </div>
  </div>

  <!-- ==================== 2. GRID 4 KARTU KPI RINGKASAN ==================== -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

    <!-- Total Anggota Petani -->
    <div class="p-5 rounded-[20px] bg-white border border-stone-200 shadow-2xs hover:shadow-sm transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Anggota Petani</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 border border-emerald-200 text-pawon-700 flex items-center justify-center">
          <i data-lucide="users" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalAnggota) }}</div>
        <div class="mt-1 flex items-center gap-1.5 text-xs text-stone-600">
          <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
          <span class="font-semibold">Petani Terdaftar di Poktan</span>
        </div>
      </div>
    </div>

    <!-- Total Petak & Luas Lahan -->
    <div class="p-5 rounded-[20px] bg-white border border-stone-200 shadow-2xs hover:shadow-sm transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Lahan Garapan</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-50 border border-orange-200 text-orange-600 flex items-center justify-center">
          <i data-lucide="map-pin" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">
          <span class="text-orange-600">{{ number_format($totalLuasLahan, 2) }}</span> <span class="text-sm font-semibold text-slate-500">Ha</span>
        </div>
        <div class="mt-1 text-xs text-slate-500 font-medium">
          Terbagi dalam {{ number_format($totalPetakLahan) }} petak lahan
        </div>
      </div>
    </div>

    <!-- Status Verifikasi Lahan -->
    <div class="p-5 rounded-[20px] bg-white border border-stone-200 shadow-2xs hover:shadow-sm transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Verifikasi Lahan</span>
        <div class="w-10 h-10 shrink-0 rounded-xl {{ $lahanMenunggu > 0 ? 'bg-amber-50 border border-amber-200 text-amber-600' : 'bg-emerald-50 border border-emerald-200 text-pawon-700' }} flex items-center justify-center">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">
          {{ $lahanTerverifikasi }} <span class="text-sm font-semibold text-slate-400">/ {{ $totalPetakLahan }}</span>
        </div>
        <div class="mt-1 text-xs {{ $lahanMenunggu > 0 ? 'text-amber-600 font-semibold' : 'text-stone-600' }}">
          {{ $lahanMenunggu > 0 ? $lahanMenunggu . ' petak butuh verifikasi' : 'Seluruh lahan terverifikasi' }}
        </div>
      </div>
    </div>

    <!-- Aktivitas 30 Hari Terakhir -->
    <div class="p-5 rounded-[20px] bg-white border border-stone-200 shadow-2xs hover:shadow-sm transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Aktivitas Petani</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 border border-emerald-200 text-pawon-700 flex items-center justify-center">
          <i data-lucide="sprout" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalAktivitasBulanIni) }}</div>
        <div class="mt-1 text-xs text-slate-500 font-medium">
          Log perawatan dalam 30 hari
        </div>
      </div>
    </div>

  </div>

  <!-- ==================== 3. DUA KOLOM UTAMA ==================== -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- ========== KOLOM KIRI: FOKUS OPERASIONAL POKTAN (7 Kolom) ========== -->
    <div class="lg:col-span-7 space-y-6">

      <!-- Widget 1: Verifikasi Lahan Petani -->
      <div class="bg-white rounded-[22px] border border-stone-200 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-200/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
              <i data-lucide="clipboard-check" class="w-4 h-4"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Verifikasi Lahan Petani</h2>
              <p class="text-xs text-slate-500 font-medium">Petak lahan yang baru diajukan atau butuh revisi berkas</p>
            </div>
          </div>
          <a href="{{ route('pengurus.lahan') }}"
            class="text-xs font-bold text-pawon-700 hover:text-pawon-800 hover:underline flex items-center gap-1">
            <span>Daftar Lahan</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="p-5 sm:p-6">
          @forelse ($lahanMenungguTinjauan as $itemLahan)
            @php
              $statusBadge = match($itemLahan->status_verifikasi) {
                'terverifikasi' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-900', 'border' => 'border-emerald-200', 'label' => 'Terverifikasi'],
                'perlu_perbaikan' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => 'Perlu Perbaikan'],
                default => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'label' => 'Menunggu Verifikasi'],
              };
            @endphp
            <div class="p-4 rounded-xl border border-stone-200 bg-[#FAF9F5] hover:bg-stone-50 transition-colors mb-3 last:mb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="text-sm font-bold text-slate-900">{{ $itemLahan->nama_lahan }}</span>
                  <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $statusBadge['bg'] }} {{ $statusBadge['text'] }} border {{ $statusBadge['border'] }}">
                    {{ $statusBadge['label'] }}
                  </span>
                  @if($itemLahan->siklusBerjalan && in_array($itemLahan->siklusBerjalan->status, ['menunggu_selesai', 'menunggu_gagal']))
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold border border-amber-300">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                      Pengajuan {{ $itemLahan->siklusBerjalan->status === 'menunggu_gagal' ? 'Gagal' : 'Selesai' }} Siklus
                    </span>
                  @endif
                </div>
                <div class="text-xs text-slate-600 flex items-center gap-2 flex-wrap">
                  <span class="flex items-center gap-1 font-medium text-slate-900">
                    <i data-lucide="user" class="w-3.5 h-3.5 text-pawon-700"></i>
                    <span>{{ $itemLahan->pengguna->nama ?? 'Petani' }}</span>
                  </span>
                  <span class="text-slate-300">•</span>
                  <span>{{ $itemLahan->komoditas->nama_komoditas ?? 'Padi' }}</span>
                  <span class="text-slate-300">•</span>
                  <span class="font-semibold text-stone-600">{{ number_format((float) $itemLahan->luas, 2) }} Ha</span>
                </div>
              </div>

              <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                <a href="{{ route('pengurus.lahan.show', $itemLahan->id_lahan) }}"
                  class="h-8 px-3 rounded-lg bg-[#4D9830] hover:bg-[#3D8024] text-white text-xs font-bold flex items-center gap-1 transition-colors shadow-2xs">
                  <span>Tinjau Lahan</span>
                  <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
              </div>
            </div>
          @empty
            <div class="py-8 text-center">
              <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-pawon-700 flex items-center justify-center mx-auto mb-2.5">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
              </div>
              <h3 class="text-sm font-bold text-slate-900">Semua Lahan Terverifikasi</h3>
              <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                Tidak ada petak lahan yang sedang menunggu verifikasi atau perlu perbaikan saat ini.
              </p>
            </div>
          @endforelse
        </div>
      </div>

      <!-- Widget 2: Catatan Aktivitas Tanam Petani Terkini -->
      <div class="bg-white rounded-[22px] border border-stone-200 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-200/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-pawon-700 shrink-0">
              <i data-lucide="clock" class="w-4 h-4"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Aktivitas Perawatan Petak Terkini</h2>
              <p class="text-xs text-slate-500 font-medium">Laporan kegiatan harian petani lewat aplikasi mobile</p>
            </div>
          </div>
          <a href="{{ route('pengurus.monitoring') }}"
            class="text-xs font-bold text-pawon-700 hover:text-pawon-800 hover:underline flex items-center gap-1">
            <span>Selengkapnya</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="divide-y divide-stone-100">
          @forelse ($aktivitasTerkini as $akt)
            @php
              $kondisiBadge = match(strtolower($akt->kondisi_tanaman ?? '')) {
                'sehat', 'sangat baik', 'baik' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-900', 'border' => 'border-emerald-200', 'label' => $akt->kondisi_tanaman],
                'terserang hama', 'kurang sehat', 'kering' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => $akt->kondisi_tanaman],
                default => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'label' => $akt->kondisi_tanaman ?? 'Normal'],
              };
            @endphp
            <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-stone-50/50 transition-colors">
              <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="text-xs font-bold text-pawon-700 uppercase tracking-wider">
                    {{ $akt->kategori ?? 'Perawatan' }}
                  </span>
                  <span class="text-slate-300">•</span>
                  <h4 class="text-sm font-bold text-slate-900">{{ $akt->judul }}</h4>
                  @if($akt->kondisi_tanaman)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $kondisiBadge['bg'] }} {{ $kondisiBadge['text'] }} border {{ $kondisiBadge['border'] }}">
                      {{ $kondisiBadge['label'] }}
                    </span>
                  @endif
                </div>
                <div class="text-xs text-slate-500 flex items-center gap-2">
                  <span class="font-medium text-slate-700">{{ $akt->pengguna->nama ?? 'Petani' }}</span>
                  <span class="text-slate-300">•</span>
                  <span>{{ $akt->lahan->nama_lahan ?? 'Petak Lahan' }}</span>
                  @if($akt->hari_setelah_tanam)
                    <span class="text-slate-300">•</span>
                    <span>{{ $akt->hari_setelah_tanam }} HST</span>
                  @endif
                </div>
              </div>

              <div class="text-right shrink-0">
                <span class="text-[11px] font-semibold text-slate-500 block">
                  {{ $akt->tanggal ? \Carbon\Carbon::parse($akt->tanggal)->locale('id')->isoFormat('D MMM YYYY') : '-' }}
                </span>
                <span class="text-[10px] text-slate-400">
                  {{ $akt->created_at ? $akt->created_at->diffForHumans() : '' }}
                </span>
              </div>
            </div>
          @empty
            <div class="py-8 text-center">
              <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-pawon-700 flex items-center justify-center mx-auto mb-2.5">
                <i data-lucide="inbox" class="w-6 h-6"></i>
              </div>
              <h3 class="text-sm font-bold text-slate-900">Belum Ada Aktivitas</h3>
              <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                Aktivitas tanam atau catatan rawat dari aplikasi mobile anggota akan muncul di sini.
              </p>
            </div>
          @endforelse
        </div>
      </div>

    </div>

    <!-- ========== KOLOM KANAN: MONITORING & PROFIL POKTAN (5 Kolom) ========== -->
    <div class="lg:col-span-5 space-y-6">

      <!-- Kartu 1: Identitas Kelompok Tani -->
      <div class="bg-white rounded-[22px] border border-stone-200 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-200/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-pawon-700 shrink-0">
              <i data-lucide="building-2" class="w-4 h-4"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Profil Kelompok Tani</h2>
              <p class="text-xs text-slate-500 font-medium">Informasi kelembagaan dan domisili</p>
            </div>
          </div>
          <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-900 border border-emerald-200">
            {{ $kelompok?->status ?? 'Aktif' }}
          </span>
        </div>

        <div class="p-5 sm:p-6 space-y-3.5">
          <div class="p-4 rounded-xl bg-stone-50 border border-stone-200 space-y-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 block">Nama Poktan</span>
            <div class="text-base font-extrabold text-slate-900">{{ $kelompok?->nama_kelompok ?? 'Kelompok Tani Belum Ditentukan' }}</div>
            <div class="text-xs text-slate-600 flex items-center gap-1.5">
              <i data-lucide="map-pin" class="w-3.5 h-3.5 text-pawon-700"></i>
              <span>{{ $kelompok?->alamat ?? ($pengurus->alamat ?? 'Wilayah Kerja Pertanian') }}</span>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-white border border-stone-200">
              <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 block">ID Kelompok</span>
              <span class="font-mono font-bold text-slate-900 mt-0.5 block">{{ $kelompok?->id_kelompok ?? '-' }}</span>
            </div>
            <div class="p-3 rounded-xl bg-white border border-stone-200">
              <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 block">Jabatan Anda</span>
              <span class="font-bold text-pawon-700 mt-0.5 block">{{ $pengurus->jabatan ?? 'Pengurus Poktan' }}</span>
            </div>
          </div>

          <div class="pt-2 border-t border-stone-200 flex items-center justify-between text-xs">
            <span class="text-slate-500">Anggota Poktan Aktif:</span>
            <span class="font-bold text-slate-900">{{ $totalAnggota }} Orang</span>
          </div>
        </div>
      </div>

      <!-- Kartu 2: Breakdown Komoditas Unggulan -->
      <div class="bg-white rounded-[22px] border border-stone-200 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-200/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-pawon-700 shrink-0">
              <i data-lucide="wheat" class="w-4 h-4"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Komoditas Budidaya</h2>
              <p class="text-xs text-slate-500 font-medium">Sebaran luasan tanaman anggota</p>
            </div>
          </div>
          <span class="text-xs font-bold text-stone-600">{{ number_format($totalLuasLahan, 2) }} Ha Total</span>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
          @forelse ($sebaranKomoditas as $itemKmdt)
            @php
              $luasKmdt = (float) ($itemKmdt->lahan_sum_luas ?? 0);
              $persenKmdt = $totalLuasLahan > 0 ? round(($luasKmdt / $totalLuasLahan) * 100) : 0;
            @endphp
            <div class="space-y-1.5">
              <div class="flex items-center justify-between text-xs">
                <span class="font-bold text-slate-900 flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-pawon-700"></span>
                  <span>{{ $itemKmdt->nama_komoditas }}</span>
                </span>
                <span class="text-slate-600 font-semibold">
                  {{ number_format($luasKmdt, 2) }} Ha <span class="text-slate-400 font-normal">({{ $persenKmdt }}%)</span>
                </span>
              </div>
              <div class="h-2.5 w-full bg-stone-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-pawon-700 to-emerald-500 rounded-full transition-all duration-500" style="width: {{ max($persenKmdt, 4) }}%"></div>
              </div>
            </div>
          @empty
            <x-empty-state
              icon="wheat"
              message="Belum ada data komoditas yang terdaftar pada petak lahan anggota."
              actionText="Kelola Lahan"
              :actionUrl="route('pengurus.lahan')" />
          @endforelse
        </div>
      </div>

    </div>

  </div>

</div>
@endsection
