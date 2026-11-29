@extends('Customer.Layout._layout')

@section('title', 'Katalog Hasil Bumi - Marketplace PawonTani')
@section('meta_description', 'Beli hasil tani segar dan komoditas pilihan langsung dari petani lokal terverifikasi PawonTani dengan filter lengkap harga dan ketersediaan.')

@section('content')
  <!-- Header Banner Mini -->
  <section class="bg-white border-b border-slate-200/80 py-5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1 font-medium">
            <a href="{{ route('marketplace.home') }}" class="hover:text-pawon-700 transition-colors">Marketplace</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-900 font-semibold">Katalog Hasil Bumi</span>
          </nav>
          <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            Katalog Produk Petani
          </h1>
        </div>

        <div class="flex items-center gap-2 text-xs text-slate-500">
          <span>Menampilkan <strong class="text-slate-900">{{ $produkList->total() }}</strong> hasil panen siap pesan</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content Layout: Sidebar Filter (Desktop) + Product Feed -->
  <section class="py-8 bg-[#FAF9F5]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">

        <!-- ==================== SIDEBAR FILTER (DESKTOP) ==================== -->
        <div class="lg:col-span-3">
          
          <form id="filter-form" action="{{ route('marketplace.katalog') }}" method="GET" class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs space-y-6 sticky top-24">
            
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
              <span class="text-sm font-extrabold text-slate-900 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-pawon-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filter Produk
              </span>
              @if(request()->hasAny(['q', 'kategori', 'komoditas', 'stok', 'min_harga', 'max_harga', 'sort']))
                <a href="{{ route('marketplace.katalog') }}" class="text-xs text-rose-600 hover:text-rose-700 font-semibold">
                  Reset
                </a>
              @endif
            </div>

            <!-- Pencarian Kata Kunci -->
            <div class="space-y-1.5">
              <label for="search-input" class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Kata Kunci</label>
              <div class="relative">
                <input type="text" id="search-input" name="q" value="{{ request('q') }}" placeholder="Cari beras, cabai..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-pawon-700 focus:bg-white focus:ring-2 focus:ring-pawon-700/10 transition-all">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
              </div>
            </div>

            <!-- Filter Kategori -->
            <div class="space-y-2">
              <label class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Kategori Komoditas</label>
              <div class="space-y-1 text-xs">
                <label class="flex items-center gap-2 p-1.5 rounded-lg {{ !request('kategori') ? 'bg-emerald-50/60 font-extrabold text-pawon-700' : 'hover:bg-slate-50' }} cursor-pointer">
                  <input type="radio" name="kategori" value="" {{ !request('kategori') ? 'checked' : '' }} onchange="this.form.submit()" class="text-pawon-700 focus:ring-pawon-700">
                  <span class="{{ !request('kategori') ? 'font-extrabold text-pawon-800' : 'text-slate-600' }}">Semua Kategori</span>
                </label>
                @foreach($kategoriList as $kat)
                  <label class="flex items-center gap-2 p-1.5 rounded-lg {{ request('kategori') == $kat ? 'bg-emerald-50/60 font-extrabold text-pawon-700' : 'hover:bg-slate-50' }} cursor-pointer">
                    <input type="radio" name="kategori" value="{{ $kat }}" {{ request('kategori') == $kat ? 'checked' : '' }} onchange="this.form.submit()" class="text-pawon-700 focus:ring-pawon-700">
                    <span class="{{ request('kategori') == $kat ? 'font-extrabold text-pawon-800' : 'text-slate-600' }}">{{ $kat }}</span>
                  </label>
                @endforeach
              </div>
            </div>

            <!-- Filter Dropdown Komoditas Spesifik -->
            <div class="space-y-1.5">
              <label for="komoditas-select" class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Jenis Komoditas</label>
              <div class="relative">
                <select id="komoditas-select" name="komoditas" onchange="this.form.submit()" class="w-full pl-3 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-pawon-700 focus:bg-white appearance-none cursor-pointer">
                  <option value="">Semua Komoditas</option>
                  @foreach($komoditasList as $kmdt)
                    <option value="{{ $kmdt->id_komoditas }}" {{ request('komoditas') == $kmdt->id_komoditas ? 'selected' : '' }}>
                      {{ $kmdt->nama_komoditas }}
                    </option>
                  @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
              </div>
            </div>

            <!-- Filter Ketersediaan Stok -->
            <div class="space-y-2">
              <label class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Status Ketersediaan</label>
              <div class="space-y-1 text-xs">
                <label class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-50 cursor-pointer">
                  <input type="radio" name="stok" value="" {{ !request('stok') ? 'checked' : '' }} onchange="this.form.submit()" class="text-pawon-700 focus:ring-pawon-700">
                  <span class="{{ !request('stok') ? 'font-bold text-slate-900' : 'text-slate-600' }}">Semua Status</span>
                </label>
                <label class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-50 cursor-pointer">
                  <input type="radio" name="stok" value="tersedia" {{ request('stok') == 'tersedia' ? 'checked' : '' }} onchange="this.form.submit()" class="text-pawon-700 focus:ring-pawon-700">
                  <span class="{{ request('stok') == 'tersedia' ? 'font-bold text-emerald-700' : 'text-slate-600' }}">Stok Siap Kirim</span>
                </label>
                <label class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-50 cursor-pointer">
                  <input type="radio" name="stok" value="habis" {{ request('stok') == 'habis' ? 'checked' : '' }} onchange="this.form.submit()" class="text-pawon-700 focus:ring-pawon-700">
                  <span class="{{ request('stok') == 'habis' ? 'font-bold text-rose-600' : 'text-slate-600' }}">Stok Habis</span>
                </label>
              </div>
            </div>

            <!-- Filter Rentang Harga -->
            <div class="space-y-2">
              <label class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Rentang Harga (Rp)</label>
              <div class="grid grid-cols-2 gap-2 text-xs">
                <input type="number" name="min_harga" value="{{ request('min_harga') }}" placeholder="Min" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs placeholder-slate-400 focus:outline-none focus:border-pawon-700">
                <input type="number" name="max_harga" value="{{ request('max_harga') }}" placeholder="Maks" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs placeholder-slate-400 focus:outline-none focus:border-pawon-700">
              </div>
            </div>

            <!-- Submit Filter Button -->
            <button type="submit" class="w-full py-2.5 rounded-xl bg-pawon-700 hover:bg-pawon-800 text-white font-bold text-xs shadow-2xs transition-colors">
              Terapkan Filter
            </button>

          </form>

        </div>

        <!-- ==================== FEED KATALOG PRODUK (9 COLS) ==================== -->
        <div class="lg:col-span-9 space-y-4">
          
          <!-- Top Sort & Active Filter Indicators -->
          <div class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200/90 shadow-2xs flex flex-wrap items-center justify-between gap-3">
            
            <!-- Quick Chips Active -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs">
              <span class="text-slate-400 text-[11px] font-medium mr-1">Filter:</span>
              @if(request('q'))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">
                  "{{ request('q') }}"
                  <a href="{{ route('marketplace.katalog', request()->except('q')) }}" class="text-slate-400 hover:text-rose-500">✕</a>
                </span>
              @endif
              @if(request('kategori'))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-pawon-50 text-pawon-800 border border-pawon-200 font-semibold text-[11px]">
                  {{ request('kategori') }}
                  <a href="{{ route('marketplace.katalog', request()->except('kategori')) }}" class="text-pawon-600 hover:text-rose-500">✕</a>
                </span>
              @endif
              @if(request('komoditas'))
                @php $selKmdt = $komoditasList->firstWhere('id_komoditas', request('komoditas')); @endphp
                @if($selKmdt)
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-pawon-50 text-pawon-800 border border-pawon-200 font-semibold text-[11px]">
                    {{ $selKmdt->nama_komoditas }}
                    <a href="{{ route('marketplace.katalog', request()->except('komoditas')) }}" class="text-pawon-600 hover:text-rose-500">✕</a>
                  </span>
                @endif
              @endif
              @if(request('stok'))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold text-[11px]">
                  Stok: {{ ucfirst(request('stok')) }}
                  <a href="{{ route('marketplace.katalog', request()->except('stok')) }}" class="text-emerald-600 hover:text-rose-500">✕</a>
                </span>
              @endif
              @if(!request()->hasAny(['q', 'kategori', 'komoditas', 'stok']))
                <span class="text-slate-500 text-xs">Semua produk ditampilkan</span>
              @endif
            </div>

            <!-- Sorting Select -->
            <div class="flex items-center gap-2 ml-auto">
              <label for="sort-select" class="text-xs text-slate-500 shrink-0 font-medium">Urutan:</label>
              <select id="sort-select" form="filter-form" name="sort" onchange="document.getElementById('filter-form').submit()" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-pawon-700 cursor-pointer">
                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga: Termurah</option>
                <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
                <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama: A - Z</option>
                <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama: Z - A</option>
              </select>
            </div>

          </div>

          <!-- Grid Produk Responsif -->
          @if($produkList->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 shadow-2xs">
              <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 border border-amber-100">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </div>
              <h3 class="text-base font-bold text-slate-900">Produk Tidak Ditemukan</h3>
              <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                Tidak ada hasil panen yang cocok dengan kombinasi filter Anda saat ini.
              </p>
              <div class="mt-5">
                <a href="{{ route('marketplace.katalog') }}" class="inline-flex items-center px-4 py-2 text-xs font-bold text-white bg-pawon-700 hover:bg-pawon-800 rounded-xl transition-colors shadow-2xs">
                  Reset Semua Filter
                </a>
              </div>
            </div>
          @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
              @foreach($produkList as $prd)
                <div class="bg-white rounded-2xl border border-stone-200/90 overflow-hidden shadow-2xs hover:shadow-lg hover:border-amber-300/60 transition-all duration-300 flex flex-col group hover:-translate-y-0.5">
                  
                  <!-- Foto Produk Rounded & Badges Sesuai Detail -->
                  <a href="{{ route('marketplace.detail', $prd->id_produk) }}" class="relative aspect-square bg-slate-50 overflow-hidden block">
                    @if($prd->foto_produk)
                      <img src="{{ $prd->foto_produk }}" alt="{{ $prd->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-3xl\'>🌾</div>';">
                    @else
                      <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-3xl">
                        🌾
                      </div>
                    @endif

                    <!-- Commodity Tag Badge Sesuai Detail -->
                    @if($prd->komoditas)
                      <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50/95 text-amber-900 backdrop-blur-xs border border-amber-200 shadow-2xs">
                        {{ $prd->komoditas->nama_komoditas }}
                      </span>
                    @endif

                    <!-- Stock Status Badge Sesuai Detail -->
                    @if($prd->is_stok_habis)
                      <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-rose-600 text-white shadow-2xs">
                        Stok Habis
                      </span>
                    @else
                      <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-600 text-white shadow-2xs flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        Tersedia
                      </span>
                    @endif
                  </a>

                  <!-- Card Content -->
                  <div class="p-4 flex flex-col flex-grow justify-between bg-white">
                    <div>
                      <a href="{{ route('marketplace.detail', $prd->id_produk) }}" class="block">
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-amber-700 transition-colors line-clamp-2 leading-snug">
                          {{ $prd->nama_produk }}
                        </h3>
                      </a>

                      <!-- Price Menyerupai Detail -->
                      <div class="mt-2 text-sm sm:text-base font-black text-orange-600">
                        {{ $prd->harga_formatted }}
                        <span class="text-[11px] font-normal text-slate-400">/ {{ $prd->satuan }}</span>
                      </div>
                    </div>

                    <!-- Seller & Stock Info Footer Sesuai Detail -->
                    <div class="mt-3.5 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 space-y-2">
                      <div class="flex items-center justify-between gap-1 text-[11px]">
                        <div class="flex items-center gap-1.5 truncate">
                          <span class="w-4 h-4 rounded-full bg-amber-50 text-amber-900 font-bold text-[9px] flex items-center justify-center shrink-0 border border-amber-200">
                            {{ strtoupper(substr($prd->pengguna?->nama ?: 'P', 0, 1)) }}
                          </span>
                          <span class="truncate font-semibold text-slate-700">
                            {{ $prd->pengguna?->nama ?: 'Petani' }}
                          </span>
                        </div>
                        <span class="shrink-0 text-[10px] text-slate-400">
                          {{ $prd->pengguna?->lokasi_nama ?: 'Lokal' }}
                        </span>
                      </div>

                      <div class="flex items-center justify-between text-[11px] pt-1">
                        <span class="text-xs font-semibold {{ $prd->is_stok_habis ? 'text-rose-500' : 'text-slate-600' }}">
                          Stok: <strong class="text-slate-800">{{ $prd->stok_tersedia }}</strong> {{ $prd->satuan }}
                        </span>
                        <a href="{{ route('marketplace.detail', $prd->id_produk) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-white bg-pawon-700 hover:bg-pawon-800 rounded-xl transition-all shadow-xs hover:shadow-sm">
                          <span>Detail</span>
                          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                      </div>
                    </div>

                  </div>

                </div>
              @endforeach
            </div>

            <!-- Pagination Clean -->
            <div class="mt-8 flex justify-center">
              {{ $produkList->links() }}
            </div>
          @endif

        </div>

      </div>

    </div>
  </section>
@endsection

