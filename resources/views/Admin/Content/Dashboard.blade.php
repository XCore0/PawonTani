@extends('Admin.Layout._layout')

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
          <span>{{ $sapaanWaktu }}, {{ auth()->user()->nama ?? 'Admin PPL' }}</span>
          <span class="text-white/40">•</span>
          <span class="text-emerald-100 font-normal">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
          Pusat Kendali Operasional <span class="text-amber-300">Pertanian</span>
        </h1>
        
        <p class="text-xs sm:text-sm text-emerald-50/90 leading-relaxed font-medium">
          Selamat datang di platform PawonTani. Pantau statistik operasional kelompok tani, kelengkapan data anggota, dan pengelolaan lahan di seluruh ekosistem.
        </p>
      </div>

      <!-- Tombol Pintas Aksi Cepat -->
      <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center shrink-0">
        <a href="{{ route('admin.kelompok') }}"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs sm:text-sm font-extrabold shadow-sm hover:shadow-md transition-all">
          <i data-lucide="users" class="w-4 h-4 text-amber-950"></i>
          <span>Kelola Kelompok</span>
        </a>
        <a href="{{ route('admin.dokumen.ringkasan') }}"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white text-xs sm:text-sm font-bold backdrop-blur-xs transition-all">
          <i data-lucide="file-check-2" class="w-4 h-4 text-amber-300"></i>
          <span>Ringkasan Dokumen</span>
        </a>
      </div>
    </div>
  </div>

  <!-- ==================== 2. GRID KPI CARDS (5 METRICS) ==================== -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    
    <!-- Kelompok Tani -->
    <div class="p-5 rounded-2xl bg-white border border-stone-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Kelompok Tani</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 border border-emerald-200 text-pawon-700 flex items-center justify-center">
          <i data-lucide="users" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($totalKelompok) }}</div>
        <div class="mt-1.5 flex items-center gap-1.5 text-xs text-emerald-700">
          <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
          <span class="font-bold">{{ $kelompokAktif }} Aktif</span>
          <span class="text-stone-600">({{ $persenKelompokAktif }}%)</span>
        </div>
      </div>
    </div>

    <!-- Total Petani -->
    <div class="p-5 rounded-2xl bg-white border border-stone-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Petani / Anggota</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center">
          <i data-lucide="sprout" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($totalPetani) }}</div>
        <div class="mt-1.5 text-xs text-stone-600 font-medium">
          + <span class="font-bold text-slate-700">{{ $totalPengurus }}</span> Pengurus Poktan
        </div>
      </div>
    </div>

    <!-- Akun Pengguna Aktif & Nonaktif -->
    <div class="p-5 rounded-2xl bg-white border border-stone-200/90 shadow-2xs hover:shadow-md hover:border-amber-300 transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Status Akun</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">
          <i data-lucide="user-check" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($totalPenggunaAktif) }} <span class="text-xs font-bold text-emerald-700">Aktif</span></div>
        <div class="mt-1.5 text-xs text-stone-600 font-medium">
          {{ number_format($totalPenggunaNonaktif) }} Akun Nonaktif
        </div>
      </div>
    </div>

    <!-- Total Luas Lahan -->
    <div class="p-5 rounded-2xl bg-white border border-stone-200/90 shadow-2xs hover:shadow-md hover:border-orange-300 transition-all flex flex-col justify-between">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Luas Lahan</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-50 border border-orange-200 text-orange-700 flex items-center justify-center">
          <i data-lucide="map-pin" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        <div class="text-2xl font-black text-orange-600 tracking-tight">{{ number_format($totalLuasLahan, 2) }} <span class="text-sm font-bold text-stone-600">Ha</span></div>
        <div class="mt-1.5 text-xs text-stone-600 font-medium">
          Dari <span class="font-bold text-slate-700">{{ number_format($totalLahan) }}</span> petak lahan
        </div>
      </div>
    </div>

    <!-- Kesiapan e-RDKK -->
    <div class="p-5 rounded-2xl bg-white border border-stone-200/90 shadow-2xs hover:shadow-md hover:border-amber-300 transition-all flex flex-col justify-between sm:col-span-2 lg:col-span-1">
      <div class="flex items-center justify-between gap-2 mb-3 min-h-10">
        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wide leading-tight min-w-0">Kesiapan e-RDKK</span>
        <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">
          <i data-lucide="file-check-2" class="w-5 h-5"></i>
        </div>
      </div>
      <div>
        @if($totalAnggotaValid == 0)
          <div class="text-sm font-bold text-stone-600">Belum ada anggota terdata</div>
          <div class="mt-1.5 text-xs">
            <a href="{{ route('admin.anggota') }}" class="font-semibold text-pawon-700 hover:text-pawon-800 hover:underline inline-flex items-center gap-1">
              <span>Kelola Anggota</span>
              <i data-lucide="arrow-right" class="w-3 h-3"></i>
            </a>
          </div>
        @else
          <div class="text-2xl font-black text-slate-900 tracking-tight">{{ $dokumenLengkapCount }} <span class="text-base font-bold text-stone-600">/ {{ $totalAnggotaValid }}</span></div>
          <div class="mt-1.5 text-xs text-stone-600 font-medium">
            Berkas KTP &amp; KK lengkap
          </div>
        @endif
      </div>
    </div>

  </div>

  <!-- ==================== 3. DUA KOLOM UTAMA ==================== -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- ========== KOLOM KIRI: KOMODITAS & KELOMPOK TANI (7 Kolom) ========== -->
    <div class="lg:col-span-7 space-y-6">

      <!-- Kartu 1: Sebaran Komoditas Wilayah Binaan -->
      <div class="bg-white rounded-2xl border border-stone-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center shrink-0">
              <i data-lucide="wheat" class="w-5 h-5"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Sebaran Komoditas Garapan</h2>
              <p class="text-xs text-stone-500 font-medium">Rekapitulasi komoditas utama dan luasan lahan binaan</p>
            </div>
          </div>
          <span class="px-3 py-1 rounded-full bg-[#FAF9F5] border border-stone-200 text-xs font-bold text-slate-700 shrink-0">{{ $totalLuasLahan > 0 ? number_format($totalLuasLahan, 2) . ' Ha' : '0 Ha' }} Total</span>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
          @forelse ($sebaranKomoditas as $kmdt)
            @php
              $luas = (float) ($kmdt->lahan_sum_luas ?? 0);
              $persen = $totalLuasLahan > 0 ? round(($luas / $totalLuasLahan) * 100) : 0;
            @endphp
            <div class="space-y-1.5">
              <div class="flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full {{ $loop->first ? 'bg-amber-500' : 'bg-pawon-700' }}"></span>
                  <span>{{ $kmdt->nama_komoditas }}</span>
                </span>
                <span class="text-slate-700 font-bold">
                  {{ number_format($luas, 2) }} Ha <span class="text-stone-400 font-medium">({{ $persen }}% • {{ $kmdt->lahan_count }} petak)</span>
                </span>
              </div>
              <div class="h-2.5 w-full bg-stone-100 rounded-full overflow-hidden">
                <div class="h-full {{ $loop->first ? 'bg-gradient-to-r from-amber-500 to-amber-400' : 'bg-gradient-to-r from-pawon-700 to-pawon-600' }} rounded-full transition-all duration-500" style="width: {{ max($persen, 4) }}%"></div>
              </div>
            </div>
          @empty
            <x-empty-state
              icon="wheat"
              message="Belum ada data komoditas yang terhubung dengan lahan terdata."
              actionText="Lihat Data Anggota"
              :actionUrl="route('admin.anggota')" />
          @endforelse
        </div>
      </div>

      <!-- Kartu 2: Kelompok Tani Binaan Terbesar -->
      <div class="bg-white rounded-2xl border border-stone-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-pawon-700 border border-emerald-200/60 flex items-center justify-center shrink-0">
              <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Kelompok Tani Binaan</h2>
              <p class="text-xs text-stone-500 font-medium">Distribusi anggota dan akumulasi lahan per kelompok</p>
            </div>
          </div>
          <a href="{{ route('admin.kelompok') }}"
            class="text-xs font-bold text-pawon-700 hover:text-pawon-800 hover:underline flex items-center gap-1 shrink-0">
            <span>Kelola Poktan</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="divide-y divide-stone-100">
          @forelse ($topKelompok as $poktan)
            <div class="p-4 sm:px-6 flex items-center justify-between hover:bg-[#FAF9F5] transition-colors">
              <div class="space-y-0.5">
                <h4 class="text-sm font-bold text-slate-900">{{ $poktan->nama_kelompok }}</h4>
                <div class="text-xs text-stone-500 flex items-center gap-2">
                  <span>{{ $poktan->desa ?? 'Kecamatan Binaan' }}</span>
                  <span class="text-stone-300">•</span>
                  <span class="font-semibold text-pawon-700">{{ $poktan->anggota_count }} Anggota</span>
                </div>
              </div>
              <div class="text-right">
                <span class="text-xs font-extrabold text-slate-900 block">{{ number_format((float) ($poktan->lahan_sum_luas ?? 0), 2) }} Ha</span>
                <span class="text-[11px] text-stone-400 font-medium">{{ $poktan->lahan_count }} Petak</span>
              </div>
            </div>
          @empty
            <div class="p-5">
              <x-empty-state
                icon="building-2"
                message="Belum ada data kelompok tani."
                actionText="Kelola Kelompok Tani"
                :actionUrl="route('admin.kelompok')" />
            </div>
          @endforelse
        </div>
      </div>

    </div>

    <!-- ========== KOLOM KANAN: MONITORING, e-RDKK, & LOG AUDIT (5 Kolom) ========== -->
    <div class="lg:col-span-5 space-y-6">

      <!-- Kartu 1: Status Kesiapan e-RDKK & Berkas -->
      <div class="bg-white rounded-2xl border border-stone-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center shrink-0">
              <i data-lucide="file-text" class="w-5 h-5"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Kesiapan Berkas e-RDKK</h2>
              <p class="text-xs text-stone-500 font-medium">Validasi syarat subsidi pupuk</p>
            </div>
          </div>
          <a href="{{ route('admin.dokumen.erdkk') }}" class="text-xs font-bold text-pawon-700 hover:text-pawon-800 hover:underline shrink-0">
            Buka Berkas
          </a>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
          <!-- Widget Status -->
          <div class="p-4 rounded-xl bg-[#FAF9F5] border border-stone-200/80 space-y-2.5">
            <div class="flex items-center justify-between text-xs">
              <span class="font-semibold text-slate-700">KTP &amp; KK Terverifikasi</span>
              <span class="font-bold text-slate-900">{{ $dokumenLengkapCount }} / {{ $totalAnggotaValid }} Petani</span>
            </div>
            @php
              $persenDokumen = $totalAnggotaValid > 0 ? round(($dokumenLengkapCount / $totalAnggotaValid) * 100) : 0;
            @endphp
            <div class="h-2.5 w-full bg-white rounded-full overflow-hidden border border-stone-200">
              <div class="h-full bg-gradient-to-r from-pawon-700 to-emerald-500 rounded-full" style="width: {{ max($persenDokumen, 2) }}%"></div>
            </div>
            <p class="text-[11px] text-stone-500">
              {{ $dokumenLengkapCount }} petani siap diekspor ke format e-RDKK Kementan.
            </p>
          </div>

          <!-- Alert SPPT Kurang -->
          <div class="p-3.5 rounded-xl border border-amber-200 bg-amber-50/70 flex items-start gap-3">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
            <div class="text-xs">
              <span class="font-bold text-amber-950 block">Catatan SPPT Lahan</span>
              <span class="text-amber-900">
                Terdapat <strong class="font-bold">{{ $spptKurangCount }} petani</strong> yang belum melampirkan berkas SPPT pada petak lahannya.
              </span>
            </div>
          </div>

          <!-- Lahan butuh verifikasi -->
          <div class="pt-1">
            <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block mb-2.5">Status Verifikasi Lahan</span>
            <div class="grid grid-cols-3 gap-2.5 text-center">
              <div class="p-3 rounded-xl bg-amber-50/80 border border-amber-200">
                <span class="text-lg font-extrabold text-amber-800 block">{{ $lahanMenungguVerifikasi }}</span>
                <span class="text-[10px] font-bold text-amber-700 uppercase">Menunggu</span>
              </div>
              <div class="p-3 rounded-xl bg-emerald-50/80 border border-emerald-200">
                <span class="text-lg font-extrabold text-emerald-800 block">{{ $lahanTerverifikasi }}</span>
                <span class="text-[10px] font-bold text-emerald-700 uppercase">Valid</span>
              </div>
              <div class="p-3 rounded-xl bg-rose-50/80 border border-rose-200">
                <span class="text-lg font-extrabold text-rose-800 block">{{ $lahanPerluPerbaikan }}</span>
                <span class="text-[10px] font-bold text-rose-700 uppercase">Revisi</span>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Kartu 2: Log Aktivitas Sistem Terkini -->
      <div class="bg-white rounded-2xl border border-stone-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-pawon-700 border border-emerald-200/60 flex items-center justify-center shrink-0">
              <i data-lucide="activity" class="w-5 h-5"></i>
            </div>
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Aktivitas Terkini</h2>
              <p class="text-xs text-stone-500 font-medium">Jejak audit sistem terbaru</p>
            </div>
          </div>
          <a href="{{ route('admin.log-aktivitas') }}"
            class="text-xs font-bold text-pawon-700 hover:text-pawon-800 hover:underline flex items-center gap-1 shrink-0">
            <span>Audit Trail</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="p-5 sm:p-6">
          <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-stone-200">
            @forelse ($recentLogs as $log)
              <div class="relative group">
                <!-- Dot icon -->
                <div class="absolute -left-6 top-1 w-3 h-3 rounded-full border-2 border-white {{ $loop->first ? 'bg-amber-500' : 'bg-pawon-700' }} shadow-xs"></div>
                
                <div class="text-xs space-y-1">
                  <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-slate-900 truncate max-w-[160px]">
                      {{ $log->actor_name ?? ($log->actor->nama ?? 'Sistem') }}
                    </span>
                    <span class="text-[11px] text-stone-400 shrink-0">
                      {{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}
                    </span>
                  </div>
                  <p class="text-slate-600 line-clamp-2 leading-relaxed">
                    {{ $log->description }}
                  </p>
                  @if ($log->event)
                    <span class="inline-block text-[10px] font-mono px-2 py-0.5 rounded bg-stone-100 text-stone-600">
                      {{ $log->event }}
                    </span>
                  @endif
                </div>
              </div>
            @empty
              <div class="text-center py-6 text-xs text-stone-400">
                Belum ada aktivitas tercatat hari ini.
              </div>
            @endforelse
          </div>
        </div>
      </div>

    </div>

  </div>

</div>
@endsection
