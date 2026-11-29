@extends('Customer.Layout._layout')

@section('title', 'PawonTani Marketplace - Hasil Tani Segar Langsung dari Petani Lokal')
@section('meta_description', 'Beli hasil bumi segar langsung dari kelompok tani binaan PawonTani. Transparansi panen, harga adil langsung dari petani, pesan mudah via WhatsApp.')

@section('content')
  <!-- ==================== 1. HERO SECTION DINAMIS ALA LANDING PAGE ==================== -->
  <section class="relative pt-6 pb-16 md:pt-10 md:pb-24 overflow-hidden bg-gradient-to-b from-white via-[#F4F9EE] to-[#F8FAFC]">
    
    <!-- Atmospheric Ambient Glows & Gradients -->
    <div class="absolute top-0 right-0 -z-10 w-[600px] h-[600px] bg-emerald-200/35 rounded-full blur-3xl pointer-events-none transform translate-x-1/3 -translate-y-1/4"></div>
    <div class="absolute top-1/2 left-0 -z-10 w-[500px] h-[500px] bg-[#E2F0D5]/50 rounded-full blur-3xl pointer-events-none transform -translate-x-1/3"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
        
        <!-- Kolom Kiri: Copywriting & Search Hero (7 Cols) -->
        <div class="lg:col-span-7 space-y-6 text-left reveal-on-scroll">
          
          <!-- Badge Pill Interaktif -->
          <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-900 text-xs font-bold tracking-wide shadow-2xs hover:bg-emerald-100/70 transition-colors">
            <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Pasar Tani Terverifikasi &bull; Kelompok Tani Binaan</span>
          </div>

          <!-- Headline Menarik & Bernapas -->
          <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-black text-slate-900 tracking-tight leading-[1.12]">
            Panen Segar Langsung dari <span class="text-pawon-700">Tangan Petani</span> Lokal.
          </h1>

          <p class="text-base sm:text-lg text-slate-600 max-w-2xl font-normal leading-relaxed">
            Dukung kemandirian pangan Indonesia dengan membeli sayur, beras, gabah, dan rempah pilihan langsung dari petani kelompok tani terdaftar. Bebas tengkulak berlapis, kualitas terjamin, dan stok terkonfirmasi riil.
          </p>

          <!-- Search Box Interaktif Berwarna Kontras -->
          <div class="pt-2 max-w-xl">
            <form action="{{ route('marketplace.katalog') }}" method="GET" class="relative flex items-center bg-white p-2 rounded-2xl shadow-xl shadow-slate-200/80 border border-slate-200/90 focus-within:border-pawon-700 focus-within:ring-3 focus-within:ring-pawon-700/15 transition-all">
              <div class="pl-3 pr-2 text-slate-400 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </div>
              <input type="text" name="q" placeholder="Cari beras, jagung, cabai, sayuran segar..." class="w-full py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent font-medium">
              <button type="submit" class="shrink-0 inline-flex items-center gap-1.5 px-6 py-3 rounded-xl bg-pawon-700 hover:bg-pawon-800 text-white font-bold text-sm transition-all shadow-md shadow-pawon-700/25 hover:translate-y-[-1px]">
                <span>Cari</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </button>
            </form>

            <!-- Popular Quick Tags -->
            <div class="flex flex-wrap items-center gap-2 mt-3 text-xs text-slate-500">
              <span class="font-medium text-slate-400">Paling dicari:</span>
              <a href="{{ route('marketplace.katalog', ['q' => 'Beras']) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-pawon-100 hover:text-pawon-800 transition-colors">Beras</a>
              <a href="{{ route('marketplace.katalog', ['q' => 'Cabai']) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-pawon-100 hover:text-pawon-800 transition-colors">Cabai</a>
              <a href="{{ route('marketplace.katalog', ['q' => 'Jagung']) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-pawon-100 hover:text-pawon-800 transition-colors">Jagung</a>
              <a href="{{ route('marketplace.katalog', ['q' => 'Sayur']) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-pawon-100 hover:text-pawon-800 transition-colors">Sayur Organik</a>
            </div>
          </div>

          <!-- Trust Badges & Real Numbers -->
          <div class="pt-6 border-t border-slate-200/80 grid grid-cols-3 gap-4 max-w-lg">
            <div class="space-y-0.5">
              <div class="text-2xl sm:text-3xl font-black text-pawon-900 tracking-tight">{{ $totalPetani > 0 ? $totalPetani : '100+' }}</div>
              <div class="text-xs text-slate-500 font-semibold">Petani Anggota</div>
            </div>
            <div class="space-y-0.5">
              <div class="text-2xl sm:text-3xl font-black text-pawon-900 tracking-tight">{{ $totalKelompok > 0 ? $totalKelompok : '12+' }}</div>
              <div class="text-xs text-slate-500 font-semibold">Kelompok Tani</div>
            </div>
            <div class="space-y-0.5">
              <div class="text-2xl sm:text-3xl font-black text-pawon-900 tracking-tight">{{ $totalProduk > 0 ? $totalProduk : '50+' }}</div>
              <div class="text-xs text-slate-500 font-semibold">Komoditas Aktif</div>
            </div>
          </div>

        </div>

        <!-- Kolom Kanan: Interactive Showcase Card (5 Cols) -->
        <div class="lg:col-span-5 relative reveal-on-scroll reveal-delay-2">
          
          <!-- Layered Background Card Dekoratif -->
          <div class="absolute inset-0 bg-pawon-700/10 rounded-3xl transform rotate-2 scale-[1.02] -z-10"></div>
          
          <div class="relative bg-white rounded-3xl p-6 sm:p-7 shadow-2xl shadow-slate-200/90 border border-slate-200/80 space-y-5">
            
            <!-- Banner Visual Highlight (Earthy Gradient dengan Badges Dinamis) -->
            <div class="relative h-60 rounded-2xl overflow-hidden p-5 flex flex-col justify-between shadow-inner border border-pawon-900/30"
                 style="background: linear-gradient(135deg, #183C23 0%, #285E36 55%, #12301A 100%); color: #ffffff;">
              
              <!-- Subtle Background Lightings -->
              <div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full blur-2xl pointer-events-none" style="background: rgba(114, 190, 74, 0.35);"></div>
              <div class="absolute -left-8 -top-8 w-36 h-36 rounded-full blur-xl pointer-events-none" style="background: rgba(245, 158, 11, 0.2);"></div>

              <!-- Top Bar Info -->
              <div class="relative z-10 flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold shadow-sm"
                      style="background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(8px);">
                  <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                  Panen Terverifikasi
                </span>
                <span class="text-xs font-bold text-emerald-200">Langsung Petani</span>
              </div>

              <!-- Bottom Content -->
              <div class="relative z-10 mt-auto space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">
                  Hasil Tani Segar Lokal
                </span>
                <h3 class="text-xl font-extrabold leading-tight text-white drop-shadow-sm">
                  Kualitas Terjamin &bull; Stok Nyata di Lahan
                </h3>
                <p class="text-xs text-emerald-100 flex items-center gap-1.5 pt-0.5">
                  <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                  Dicatat dan ditimbang langsung oleh anggota kelompok tani
                </p>
              </div>

            </div>

            <!-- 3 Mini Feature Points -->
            <div class="grid grid-cols-2 gap-3 text-xs">
              <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100 space-y-1">
                <span class="text-slate-400 font-medium block">Pemesanan</span>
                <p class="font-extrabold text-slate-900 flex items-center gap-1.5">
                  <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                  WhatsApp Resmi
                </p>
              </div>
              <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100 space-y-1">
                <span class="text-slate-400 font-medium block">Harga Hasil Panen</span>
                <p class="font-extrabold text-slate-900 flex items-center gap-1.5">
                  <span class="w-2 h-2 rounded-full bg-pawon-600"></span>
                  Transparan &amp; Adil
                </p>
              </div>
            </div>

            <!-- CTA Button -->
            <a href="{{ route('marketplace.katalog') }}" class="w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-2xl bg-pawon-700 hover:bg-pawon-800 text-white font-bold text-sm shadow-lg shadow-pawon-700/20 transition-all hover:translate-y-[-1px]">
              <span>Jelajahi Semua Hasil Bumi</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>

          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- ==================== 2. KATEGORI & KOMODITAS UNGGULAN ==================== -->
  @if($komoditasList->isNotEmpty())
  <section class="py-12 bg-white border-y border-slate-200/80 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-pawon-700 bg-pawon-50 px-2.5 py-1 rounded-md border border-pawon-200">
            Kategori Pilihan
          </span>
          <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">Pilih Berdasarkan Komoditas</h2>
          <p class="text-sm text-slate-500 mt-1">
            Temukan hasil tani favorit Anda langsung dari kelompok tani produsen.
          </p>
        </div>
        <a href="{{ route('marketplace.katalog') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-pawon-700 hover:text-pawon-800 shrink-0 group">
          <span>Buka Semua Katalog ({{ $komoditasList->count() }} Komoditas)</span>
          <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>

      <!-- Kategori Chips Row -->
      <div class="flex flex-wrap items-center gap-2 mb-6">
        <a href="{{ route('marketplace.katalog') }}" 
           class="px-4 py-2 text-xs font-bold rounded-xl bg-pawon-700 text-white shadow-2xs transition-colors hover:bg-pawon-800">
          Semua Kategori
        </a>
        @foreach(['Sayur & Hortikultura', 'Pangan Lokal', 'Buah-buahan', 'Perkebunan & Rempah'] as $kat)
          <a href="{{ route('marketplace.katalog', ['kategori' => $kat]) }}" 
             class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-50 text-slate-700 border border-slate-200/90 hover:bg-pawon-50 hover:text-pawon-800 hover:border-pawon-300 transition-colors">
            {{ $kat }}
          </a>
        @endforeach
      </div>

      <!-- Grid Komoditas Cards Ringkas -->
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3 sm:gap-4">
        @foreach($komoditasList->take(6) as $kmdt)
          <a href="{{ route('marketplace.katalog', ['komoditas' => $kmdt->id_komoditas]) }}" 
             class="group bg-slate-50 hover:bg-white border border-slate-200/80 hover:border-pawon-500 rounded-2xl p-4 text-center transition-all duration-200 hover:shadow-md flex flex-col items-center justify-center">
            
            <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-pawon-800 flex items-center justify-center font-bold text-sm mb-2 group-hover:bg-pawon-700 group-hover:text-white group-hover:border-pawon-700 transition-all shadow-2xs">
              {{ strtoupper(substr($kmdt->nama_komoditas, 0, 2)) }}
            </div>

            <h3 class="text-xs font-bold text-slate-900 group-hover:text-pawon-700 transition-colors line-clamp-1">
              {{ $kmdt->nama_komoditas }}
            </h3>
            <span class="text-[10px] text-slate-400 font-medium mt-0.5 line-clamp-1">
              {{ $kmdt->kategori ?: 'Komoditas' }}
            </span>
          </a>
        @endforeach

        <a href="{{ route('marketplace.katalog') }}" 
           class="group bg-pawon-50/70 hover:bg-pawon-100 border border-dashed border-pawon-300 rounded-2xl p-4 text-center transition-all flex flex-col items-center justify-center">
          <div class="w-12 h-12 rounded-xl bg-pawon-200 text-pawon-800 flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </div>
          <span class="text-xs font-bold text-pawon-800">Lihat Semua</span>
          <span class="text-[10px] text-pawon-600 font-medium">Di Katalog</span>
        </a>
      </div>

    </div>
  </section>
  @endif

  <!-- ==================== 3. ETALASE PRODUK PILIHAN ==================== -->
  <section class="py-14 md:py-20 bg-[#F8FAFC] reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-pawon-700 bg-pawon-50 px-2.5 py-1 rounded-md border border-pawon-200">
            Katalog Unggulan
          </span>
          <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">Produk Panen Siap Pesan</h2>
          <p class="text-sm text-slate-500 mt-1">
            Daftar komoditas segar yang telah diverifikasi dan siap dikirim oleh petani.
          </p>
        </div>

        <a href="{{ route('marketplace.katalog') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-pawon-700 bg-white hover:bg-pawon-50 border border-slate-200 rounded-xl shadow-2xs transition-all shrink-0">
          <span>Lihat Semua Produk ({{ $totalProduk }})</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>

      @if($produkTerbaru->isEmpty())
        <div class="w-full bg-white rounded-2xl border border-slate-200 py-14 px-6 text-center shadow-2xs max-w-xl mx-auto">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-pawon-50 border border-pawon-200/80 flex items-center justify-center text-3xl mb-4 text-pawon-700">
            🌱
          </div>
          <h3 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
            Katalog Panen Baru Sedang Disiapkan
          </h3>
          <p class="text-slate-500 text-xs sm:text-sm mt-2 max-w-md mx-auto leading-relaxed">
            Petani anggota kelompok tani sedang memperbarui stok panen terbaru melalui aplikasi mobile PawonTani.
          </p>
          <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('marketplace.katalog') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-pawon-700 hover:bg-pawon-800 rounded-xl transition-colors shadow-2xs">
              <span>Buka Seluruh Katalog</span>
            </a>
          </div>
        </div>
      @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3.5 sm:gap-4">
          @foreach($produkTerbaru as $prd)
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-2xs hover:shadow-md hover:border-pawon-300 transition-all duration-200 flex flex-col group">
              
              <!-- Product Image Container -->
              <a href="{{ route('marketplace.detail', $prd->id_produk) }}" class="relative aspect-square bg-slate-50 overflow-hidden block">
                @if($prd->foto_produk)
                  <img src="{{ $prd->foto_produk }}" alt="{{ $prd->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-3xl\'>🌾</div>';">
                @else
                  <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-3xl">
                    🌾
                  </div>
                @endif

                <!-- Commodity Tag Badge -->
                @if($prd->komoditas)
                  <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-white/95 text-slate-700 backdrop-blur-xs border border-slate-200 shadow-2xs">
                    {{ $prd->komoditas->nama_komoditas }}
                  </span>
                @endif

                <!-- Stock Status Badge -->
                @if($prd->is_stok_habis)
                  <span class="absolute top-2 right-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-600 text-white shadow-2xs">
                    Habis
                  </span>
                @endif
              </a>

              <!-- Product Info -->
              <div class="p-3.5 flex flex-col flex-grow justify-between bg-white">
                <div>
                  <a href="{{ route('marketplace.detail', $prd->id_produk) }}">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-pawon-700 transition-colors line-clamp-2 leading-snug">
                      {{ $prd->nama_produk }}
                    </h3>
                  </a>

                  <!-- Price -->
                  <div class="mt-2 text-sm sm:text-base font-extrabold text-pawon-800">
                    {{ $prd->harga_formatted }}
                    <span class="text-[11px] font-normal text-slate-400">/ {{ $prd->satuan }}</span>
                  </div>
                </div>

                <!-- Seller & Footer -->
                <div class="mt-3.5 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 space-y-1.5">
                  <div class="flex items-center justify-between gap-1">
                    <span class="truncate font-semibold text-slate-700">
                      {{ $prd->pengguna?->nama ?: 'Petani' }}
                    </span>
                    <span class="shrink-0 text-[10px] text-slate-400">
                      {{ $prd->pengguna?->lokasi_nama ?: 'Lokal' }}
                    </span>
                  </div>
                  <div class="flex items-center justify-between text-[11px] pt-0.5">
                    <span class="text-xs font-semibold {{ $prd->is_stok_habis ? 'text-rose-500' : 'text-slate-600' }}">
                      Stok: {{ $prd->stok_tersedia }} {{ $prd->satuan }}
                    </span>
                    <a href="{{ route('marketplace.detail', $prd->id_produk) }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold text-white bg-pawon-700 hover:bg-pawon-800 rounded-lg transition-colors">
                      Detail
                    </a>
                  </div>
                </div>

              </div>

            </div>
          @endforeach
        </div>
      @endif

    </div>
  </section>

  <!-- ==================== 4. PANDUAN CARA BELI INTERAKTIF (STEP 1-4) ==================== -->
  <section id="panduan-beli" class="py-14 md:py-20 bg-white border-t border-slate-200/80 scroll-mt-20 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-wider text-pawon-700 bg-pawon-50 px-3 py-1 rounded-md border border-pawon-200">
          Alur Transaksi Transparan
        </span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">
          Cara Mudah Belanja Hasil Bumi
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
          Hanya 4 langkah mudah untuk mendapatkan hasil panen segar langsung dari kelompok tani.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200/90 space-y-3 relative hover:shadow-md transition-shadow reveal-on-scroll reveal-delay-1">
          <div class="w-10 h-10 rounded-xl bg-pawon-700 text-white font-black text-sm flex items-center justify-center shadow-xs">
            01
          </div>
          <h3 class="text-base font-bold text-slate-900">Pilih Komoditas</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Telusuri katalog produk panen segar dari berbagai anggota kelompok tani terverifikasi.
          </p>
        </div>

        <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200/90 space-y-3 relative hover:shadow-md transition-shadow reveal-on-scroll reveal-delay-2">
          <div class="w-10 h-10 rounded-xl bg-pawon-700 text-white font-black text-sm flex items-center justify-center shadow-xs">
            02
          </div>
          <h3 class="text-base font-bold text-slate-900">Cek Spesifikasi &amp; Stok</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Periksa harga resmi, satuan volume, profil kelompok tani, serta ketersediaan stok fisik riil.
          </p>
        </div>

        <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200/90 space-y-3 relative hover:shadow-md transition-shadow reveal-on-scroll reveal-delay-3">
          <div class="w-10 h-10 rounded-xl bg-[#25D366] text-white font-black text-sm flex items-center justify-center shadow-xs">
            03
          </div>
          <h3 class="text-base font-bold text-slate-900">Hubungi WhatsApp Petani</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Klik tombol pesan WhatsApp untuk mengirim format pemesanan otomatis ke kontak resmi petani.
          </p>
        </div>

        <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200/90 space-y-3 relative hover:shadow-md transition-shadow reveal-on-scroll reveal-delay-4">
          <div class="w-10 h-10 rounded-xl bg-pawon-800 text-white font-black text-sm flex items-center justify-center shadow-xs">
            04
          </div>
          <h3 class="text-base font-bold text-slate-900">Pengiriman &amp; Panen</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Sepakati armada pengiriman, timbangan panen, dan pembayaran secara langsung dan adil.
          </p>
        </div>

      </div>

    </div>
  </section>

  <!-- ==================== 5. CALL TO ACTION PORTAL ==================== -->
  <section class="py-14 bg-gradient-to-br from-[#183C23] via-[#204E2D] to-[#12331C] text-white reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
        
        <div class="max-w-2xl space-y-3">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold"
               style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25);">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span>Ekosistem PawonTani</span>
          </div>
          <h3 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
            Ingin Hasil Panen Kelompok Tani Anda Terhubung ke Pasar Ini?
          </h3>
          <p class="text-sm text-emerald-100 leading-relaxed">
            PawonTani menyediakan aplikasi mobile bagi anggota petani untuk mencatat lahan, memantau musim tanam, mencatat bukti panen timbangan, hingga memasarkan produk secara terpusat.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 shrink-0">
          <a href="{{ route('home') }}" class="px-6 py-3.5 rounded-2xl bg-white text-pawon-900 font-extrabold text-sm hover:bg-emerald-50 transition-colors shadow-lg">
            Pelajari Sistem PawonTani
          </a>
          <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-2xl bg-white/15 text-white border border-white/30 font-bold text-sm hover:bg-white/20 transition-colors">
            Masuk Sistem Petani
          </a>
        </div>

      </div>

    </div>
  </section>
@endsection

