<!-- ==================== SIDEBAR COMPONENT ==================== -->
<!-- Backdrop for mobile drawer -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 lg:hidden hidden transition-opacity duration-300"></div>

<aside id="sidebar"
  class="fixed top-0 left-0 z-50 h-screen w-[230px] bg-white border-r border-stone-200 flex flex-col h-screen overflow-y-hidden transition-transform duration-300 -translate-x-full lg:translate-x-0 select-none">

  <!-- 1. Sidebar Header (Brand Logo & Name) -->
  <div class="relative h-16 px-4 flex items-center justify-center border-b border-stone-200 shrink-0">
    <a href="{{ route('pengurus.dashboard') }}" class="flex items-center justify-center group py-1">
      <img src="{{ asset('images/Logo2.png') }}" alt="PawonTani Logo" class="h-9 sm:h-10 w-auto max-w-[170px] object-contain hover:opacity-95 transition-opacity">
    </a>
    <!-- Mobile Close Button -->
    <button id="sidebar-close-btn" class="absolute right-4 lg:hidden p-1.5 text-stone-500 hover:text-slate-900 rounded-lg hover:bg-stone-100" aria-label="Tutup Menu">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>
  </div>

  <!-- 2. Navigation Menus -->
  <div class="flex-1 overflow-y-auto py-3 px-3 space-y-4">

      <!-- Section: MENU UTAMA -->
      <div>
        <span class="block px-3 mb-2 text-[11px] font-semibold text-stone-500 tracking-wider uppercase">
          Menu Utama
        </span>
        <nav class="space-y-1">
          <!-- Dashboard -->
          <a href="{{ route('pengurus.dashboard') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('pengurus.dashboard') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.dashboard') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Dashboard</span>
          </a>

          <!-- Kelola Anggota -->
          <a href="{{ route('pengurus.anggota') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('pengurus.anggota') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="users" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.anggota') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Kelola Anggota</span>
          </a>

          <!-- Kelola Lahan -->
          <a href="{{ route('pengurus.lahan') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.lahan*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="map" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.lahan*') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Kelola Lahan</span>
          </a>

          <!-- Dokumen Anggota dan Lahan -->
          <a href="{{ route('pengurus.dokumen') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.dokumen*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="file-check" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.dokumen*') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Dokumen Anggota & Lahan</span>
          </a>

          <!-- Monitoring Pertanian -->
          <a href="{{ route('pengurus.monitoring') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.monitoring') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="leaf" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.monitoring') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Monitoring Pertanian</span>
          </a>

          <!-- Panen -->
          <a href="{{ route('pengurus.panen') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.panen') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="wheat" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.panen') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Panen</span>
          </a>

          <!-- Penjualan -->
          <a href="{{ route('pengurus.penjualan') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.penjualan') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.penjualan') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Penjualan</span>
          </a>

          <!-- Laporan -->
          <a href="{{ route('pengurus.laporan') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.laporan') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="file-text" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.laporan') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Laporan</span>
          </a>
        </nav>
      </div>

      <!-- Section: INFORMASI -->
      <div>
        <span class="block px-3 mb-2 text-[11px] font-semibold text-stone-500 tracking-wider uppercase">
          Informasi
        </span>
        <nav class="space-y-1">
          <!-- Informasi & Prediksi -->
          <a href="{{ route('pengurus.informasi') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.informasi') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="info" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.informasi') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Informasi & Prediksi</span>
          </a>

          <!-- Edukasi -->
          <a href="{{ route('pengurus.edukasi') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all group {{ request()->routeIs('pengurus.edukasi') ? 'bg-emerald-50 text-emerald-800 font-semibold' : '' }}">
            <i data-lucide="book-open" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('pengurus.edukasi') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Edukasi</span>
          </a>
        </nav>
      </div>
    </div>
  </div>

  <!-- 3. Sidebar Footer (User Card & Keluar Button) -->
  <div class="mt-auto p-3 border-t border-stone-200 bg-white shrink-0">

    <form method="POST" action="{{ route('logout') }}" class="w-full">
      @csrf
      <button type="submit" class="w-full flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-100 transition-colors cursor-pointer">
        <i data-lucide="log-out" class="w-3.5 h-3.5 mr-2"></i>
        Keluar
      </button>
    </form>
  </div>

</aside>
