<!-- ==================== SIDEBAR COMPONENT ==================== -->
<!-- Backdrop for mobile drawer -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 lg:hidden hidden transition-opacity duration-300"></div>

<aside id="sidebar"
  class="fixed top-0 left-0 z-50 h-screen w-[230px] bg-[#FAF9F5] border-r border-stone-200 flex flex-col h-screen overflow-y-hidden transition-transform duration-300 -translate-x-full lg:translate-x-0 select-none">

  <!-- 1. Sidebar Header (Brand Logo & Name) -->
  <div class="relative h-16 px-4 flex items-center justify-center border-b border-stone-200 shrink-0">
      <a href="{{ route('admin.pengurus') }}" class="flex items-center justify-center group py-1">
        <img src="{{ asset('images/Logo2.png') }}" alt="PawonTani Logo" class="h-9 sm:h-10 w-auto max-w-[170px] object-contain hover:opacity-95 transition-opacity">
      </a>
      <!-- Mobile Close Button -->
      <button id="sidebar-close-btn" class="absolute right-4 lg:hidden p-1.5 text-stone-400 hover:text-slate-700 rounded-lg hover:bg-stone-100" aria-label="Tutup Menu">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- 2. Navigation Menus -->
    <div class="flex-1 overflow-y-auto py-3 px-3 space-y-4">

      <!-- Section: MENU UTAMA -->
      <div>
        <span class="block px-3 mb-2 text-[11px] font-semibold text-stone-400 tracking-wider uppercase">
          Menu Utama
        </span>
        <nav class="space-y-1">
          <!-- Dashboard -->
          <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Dashboard</span>
          </a>

          <!-- Kelompok Tani -->
          <a href="{{ route('admin.kelompok') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.kelompok') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="users" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('admin.kelompok') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Kelompok Tani</span>
          </a>

          <!-- Pengurus -->
          <a href="{{ route('admin.pengurus') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.pengurus') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="user-check" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('admin.pengurus') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Pengurus</span>
          </a>

          <!-- Data Anggota -->
          <a href="{{ route('admin.anggota') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.anggota*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="users-round" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('admin.anggota*') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Data Anggota</span>
          </a>

          <!-- Permintaan Keanggotaan -->
          <a href="{{ route('admin.permintaan-keanggotaan') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.permintaan-keanggotaan*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="user-plus" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('admin.permintaan-keanggotaan*') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Permintaan Keanggotaan</span>
          </a>

          <!-- Ringkasan Dokumen -->
          <a href="{{ route('admin.dokumen.ringkasan') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.dokumen.*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="folder-check" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dokumen.*') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }} transition-colors"></i>
            <span>Dokumen Anggota & Lahan</span>
          </a>

          <!-- Edukasi -->
          <details class="group" data-education-menu {{ request()->routeIs('admin.edukasi.*') ? 'open' : '' }}>
            <summary class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-all cursor-pointer list-none">
              <span class="flex items-center gap-3">
                <i data-lucide="book-open" class="w-4 h-4 shrink-0 text-stone-500 group-hover:text-slate-900 transition-colors"></i>
                <span>Konten &amp; Edukasi</span>
              </span>
              <i data-lucide="chevron-down" class="w-4 h-4 shrink-0 text-stone-400 transition-transform group-open:rotate-180"></i>
            </summary>
            <div class="mt-1 ml-7 space-y-1 border-l border-stone-200 pl-3">
              <a href="{{ route('admin.edukasi.tips') }}"
                class="block rounded-lg px-3 py-2 text-xs font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-colors">
                Tips
              </a>
              <a href="{{ route('admin.edukasi.artikel') }}"
                class="block rounded-lg px-3 py-2 text-xs font-medium transition-colors {{ request()->routeIs('admin.edukasi.artikel*') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                Artikel
              </a>
              <a href="{{ route('admin.edukasi.panduan') }}"
                class="block rounded-lg px-3 py-2 text-xs font-medium text-stone-600 hover:bg-stone-100/80 hover:text-slate-900 transition-colors">
                Panduan
              </a>
            </div>
          </details>

          <!-- Aktivitas -->
          <a href="{{ route('admin.log-aktivitas') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.log-aktivitas') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="activity" class="w-4 h-4 shrink-0 text-stone-500 group-hover:text-slate-900 transition-colors"></i>
            <span>Log Aktivitas</span>
          </a>

          <!-- Notifikasi -->
          <a href="{{ route('admin.notifikasi') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('admin.notifikasi') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
            <i data-lucide="bell" class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('admin.notifikasi') ? 'text-emerald-700' : 'text-stone-500 group-hover:text-slate-900' }}"></i>
            <span>Notifikasi</span>
          </a>
        </nav>
      </div>

    </div>
  </div>

  <!-- 3. Sidebar Footer: hanya tombol Keluar -->
  <div class="mt-auto p-3 border-t border-stone-200 bg-[#FAF9F5] shrink-0">
    <form method="POST" action="{{ route('logout') }}" class="w-full">
      @csrf
      <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 py-2 text-xs font-semibold text-red-600 hover:bg-red-100 transition-colors cursor-pointer">
        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
        Keluar
      </button>
    </form>
  </div>

</aside>