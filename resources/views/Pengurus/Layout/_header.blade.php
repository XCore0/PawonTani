<!-- ==================== TOP HEADER BAR ==================== -->
<header class="sticky top-0 z-30 h-16 bg-white border-b border-stone-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 select-none">

  <!-- Left: Mobile Menu Toggle & Breadcrumbs -->
  <div class="flex items-center gap-3 sm:gap-4">
    <!-- Hamburger button for mobile/tablet -->
    <button id="sidebar-open-btn" type="button"
      class="lg:hidden p-2 rounded-xl text-stone-600 hover:text-slate-900 hover:bg-stone-100/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pawon-500 focus-visible:ring-offset-2 transition-colors"
      aria-label="Buka Menu Navigasi">
      <i data-lucide="menu" class="w-5 h-5"></i>
    </button>

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs sm:text-sm">
      <a href="{{ route('pengurus.dashboard') }}" class="font-medium text-stone-600 hover:text-emerald-700 transition-colors">
        PawonTani
      </a>
      <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
      <span data-pengurus-page-title class="font-bold text-slate-900">
        @yield('title', 'Pengurus')
      </span>
    </nav>
  </div>

  <!-- Right: Notifications & User Profile -->
  <div class="flex items-center gap-3">

    <!-- Kelompok Badge -->
    <span class="hidden rounded-full border border-[#B8D99B] bg-emerald-50 px-3 py-1.5 text-[10px] font-semibold text-emerald-800 sm:block">
      <i data-lucide="sprout" class="mr-1 inline h-3 w-3"></i>{{ auth()->user()->kelompokTani->nama_kelompok ?? 'Kelompok Tani' }}
    </span>

    <!-- Notification Dropdown -->
    <div class="relative" data-header-dropdown>
      <button type="button" data-dropdown-trigger="notification-dropdown"
        class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-slate-900 hover:bg-stone-100/80 flex items-center justify-center transition-colors relative cursor-pointer"
        aria-label="Notifikasi">
        <i data-lucide="bell" class="w-4 h-4 sm:w-[18px] sm:h-[18px]"></i>
        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#F4A020] ring-2 ring-white"></span>
      </button>
      <div id="notification-dropdown" class="absolute right-0 top-12 z-50 hidden w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-stone-200 px-4 py-3">
          <div>
            <span class="block text-sm font-bold text-slate-900">Notifikasi</span>
            <span class="mt-0.5 block text-[10px] text-stone-500">Pembaruan terbaru untuk Anda</span>
          </div>
          <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-800">3 baru</span>
        </div>
        <div class="max-h-[360px] divide-y divide-stone-100 overflow-y-auto">
          <a href="{{ route('pengurus.anggota') }}" data-pengurus-title="Kelola Anggota" class="flex items-start gap-3 px-4 py-3 transition-colors hover:bg-stone-50">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800"><i data-lucide="user-plus" class="h-4 w-4"></i></span>
            <span class="min-w-0 flex-1"><span class="block text-xs font-bold text-slate-900">Anggota baru bergabung</span><span class="mt-0.5 block text-[11px] leading-relaxed text-stone-600">Satu data anggota baru masuk.</span><span class="mt-1 block text-[10px] text-stone-500">1 jam lalu</span></span>
            <i data-lucide="chevron-right" class="mt-2 h-3.5 w-3.5 shrink-0 text-stone-400"></i>
          </a>
          <a href="{{ route('pengurus.dashboard') }}" data-pengurus-title="Dashboard" class="flex items-start gap-3 px-4 py-3 transition-colors hover:bg-stone-50">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><i data-lucide="wheat" class="h-4 w-4"></i></span>
            <span class="min-w-0 flex-1"><span class="block text-xs font-bold text-slate-900">Musim panen segera</span><span class="mt-0.5 block text-[11px] leading-relaxed text-stone-600">Persiapan panen dalam 2 minggu.</span><span class="mt-1 block text-[10px] text-stone-500">3 jam lalu</span></span>
            <i data-lucide="chevron-right" class="mt-2 h-3.5 w-3.5 shrink-0 text-stone-400"></i>
          </a>
          <a href="{{ route('pengurus.anggota') }}" data-pengurus-title="Kelola Anggota" class="flex items-start gap-3 px-4 py-3 transition-colors hover:bg-stone-50">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700"><i data-lucide="info" class="h-4 w-4"></i></span>
            <span class="min-w-0 flex-1"><span class="block text-xs font-bold text-slate-900">Data anggota diperbarui</span><span class="mt-0.5 block text-[11px] leading-relaxed text-stone-600">Informasi kontak telah diubah.</span><span class="mt-1 block text-[10px] text-stone-500">Kemarin</span></span>
            <i data-lucide="chevron-right" class="mt-2 h-3.5 w-3.5 shrink-0 text-stone-400"></i>
          </a>
        </div>
        <a href="{{ route('pengurus.dashboard') }}" data-pengurus-title="Dashboard" class="block border-t border-stone-200 px-4 py-3 text-center text-xs font-bold text-emerald-700 hover:bg-stone-50">Lihat selengkapnya</a>
      </div>
    </div>

    <!-- Profile Dropdown -->
    <div class="relative" data-header-dropdown>
      <button type="button" data-dropdown-trigger="profile-dropdown" class="flex items-center gap-2.5 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl bg-white border border-stone-200 hover:bg-stone-100/80 transition-colors cursor-pointer select-none">
        @if(auth()->user() && auth()->user()->foto_profil)
          <img src="{{ asset(auth()->user()->foto_profil) }}" alt="{{ auth()->user()->nama }}" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover shadow-2xs shrink-0">
        @else
          <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-tr from-[#2B571B] to-[#4D9830] text-white flex items-center justify-center font-bold text-xs shadow-2xs shrink-0">
            {{ strtoupper(substr(auth()->user()->nama ?? 'S', 0, 1)) }}
          </div>
        @endif
        <div class="hidden sm:flex flex-col text-left">
          <span class="text-xs font-bold text-slate-900 leading-tight">
            {{ auth()->user()->nama ?? 'Pengurus' }}
          </span>
          <span class="text-[10px] text-stone-500 leading-tight">
            {{ auth()->user()->jabatan ?? 'Ketua Kelompok' }}
          </span>
        </div>
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-stone-600"></i>
      </button>
      <div id="profile-dropdown" class="absolute right-0 top-12 z-50 hidden w-48 overflow-hidden rounded-2xl border border-stone-200 bg-white p-1.5 shadow-xl">
        <a href="{{ route('pengurus.profil') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-semibold text-stone-600 hover:bg-stone-100 hover:text-slate-900"><i data-lucide="user" class="h-4 w-4"></i>Profil</a>
        <form method="POST" action="{{ route('logout') }}" class="w-full">
          @csrf
          <button type="submit" class="w-full flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer"><i data-lucide="log-out" class="h-4 w-4"></i>Keluar</button>
        </form>
      </div>
    </div>

  </div>

</header>
