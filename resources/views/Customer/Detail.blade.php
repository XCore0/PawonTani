@extends('Customer.Layout._layout')

@section('title', $produk->nama_produk . ' - Marketplace PawonTani')
@section('meta_description', Str::limit(strip_tags($produk->deskripsi ?: $produk->nama_produk . ' segar dari petani PawonTani.'), 150))

@section('content')
  @php
    // Normalisasi nomor WhatsApp penjual jika diizinkan untuk kontak publik
    $rawPhone = $produk->pengguna?->kontak_publik_aktif ? $produk->pengguna?->no_telepon : null;
    $waNumber = null;
    if ($rawPhone) {
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $waNumber = '62' . substr($cleanPhone, 1);
        } elseif (str_starts_with($cleanPhone, '62')) {
            $waNumber = $cleanPhone;
        }
    }

    $productUrl = url()->current();
    $waMessage = rawurlencode("Halo, saya tertarik dengan produk {$produk->nama_produk} yang Anda jual di Marketplace PawonTani. Apakah produk ini masih tersedia?\n{$productUrl}");
    $waLink = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : null;
  @endphp

  <!-- Breadcrumbs Bar Clean -->
  <section class="bg-white border-b border-slate-200/80 py-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium truncate">
        <a href="{{ route('marketplace.home') }}" class="hover:text-pawon-700 transition-colors">Marketplace</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('marketplace.katalog') }}" class="hover:text-pawon-700 transition-colors">Katalog</a>
        @if($produk->komoditas)
          <span class="text-slate-300">/</span>
          <a href="{{ route('marketplace.katalog', ['komoditas' => $produk->id_komoditas]) }}" class="hover:text-pawon-700 transition-colors">
            {{ $produk->komoditas->nama_komoditas }}
          </a>
        @endif
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-semibold truncate">{{ $produk->nama_produk }}</span>
      </nav>
    </div>
  </section>

  <!-- Product Detail Section: Modern Clean E-Commerce -->
  <section class="py-8 sm:py-10 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Left Column: Product Photo & Badges (5 Cols) -->
        <div class="lg:col-span-5">
          <div class="sticky top-24 bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs space-y-4">
            
            <div class="relative aspect-square rounded-xl bg-slate-50 overflow-hidden flex items-center justify-center border border-slate-100">
              @if($produk->foto_produk)
                <img src="{{ $produk->foto_produk }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-5xl\'>🌾</div>';">
              @else
                <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-5xl">
                  🌾
                </div>
              @endif

              <!-- Floating Stock Badge -->
              @if($produk->is_stok_habis)
                <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-md text-xs font-bold bg-rose-600 text-white shadow-xs">
                  Stok Habis
                </span>
              @else
                <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-md text-xs font-bold bg-emerald-600 text-white shadow-xs flex items-center gap-1.5">
                  <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                  Tersedia: {{ $produk->stok_tersedia }} {{ $produk->satuan }}
                </span>
              @endif
            </div>

            <!-- Share & Guarantee Strip -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
              <span class="text-slate-500 font-medium flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Panen Petani Langsung
              </span>
              <button type="button" onclick="copyProductLink()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition-colors">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <span>Salin Tautan</span>
              </button>
            </div>

          </div>
        </div>

        <!-- Right Column: Product Detail & WhatsApp Order CTA (7 Cols) -->
        <div class="lg:col-span-7 space-y-5">

          <!-- Main Info Card -->
          <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-5">
            
            <div>
              @if($produk->komoditas)
                <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-pawon-50 text-pawon-800 border border-pawon-200/70 mb-2">
                  {{ $produk->komoditas->nama_komoditas }} &bull; {{ $produk->komoditas->kategori ?: 'Hasil Panen' }}
                </span>
              @endif
              <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                {{ $produk->nama_produk }}
              </h1>
            </div>

            <!-- Price Display Bar -->
            <div class="bg-slate-50 rounded-xl p-4 sm:p-5 border border-slate-200/80 flex flex-wrap items-baseline justify-between gap-3">
              <div>
                <span class="text-xs text-slate-400 block font-medium">Harga Resmi Petani:</span>
                <div class="text-2xl sm:text-3xl font-black text-pawon-800">
                  {{ $produk->harga_formatted }}
                  <span class="text-xs sm:text-sm font-normal text-slate-500">/ {{ $produk->satuan }}</span>
                </div>
              </div>

              @if($produk->jenis_harga === 'rentang')
                <div class="text-xs text-amber-800 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-200">
                  Harga negosiasi volume / kualitas panen
                </div>
              @endif
            </div>

            <!-- Stock Metrics Quick Grid -->
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3 text-xs">
              <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/60">
                <span class="text-slate-400 block">Stok Tersedia</span>
                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $produk->stok_tersedia }} {{ $produk->satuan }}</p>
              </div>
              <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/60">
                <span class="text-slate-400 block">Total Terjual</span>
                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $produk->total_terjual }} {{ $produk->satuan }}</p>
              </div>
              <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/60">
                <span class="text-slate-400 block">Ketersediaan</span>
                <p class="text-sm font-bold {{ $produk->is_stok_habis ? 'text-rose-600' : 'text-emerald-700' }} mt-0.5">
                  {{ $produk->is_stok_habis ? 'Habis' : 'Siap Kirim' }}
                </p>
              </div>
            </div>

            <!-- Description -->
            <div>
              <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider text-slate-500 mb-2">Deskripsi Produk</h3>
              <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50/60 p-4 rounded-xl border border-slate-100">
                {{ $produk->deskripsi ?: 'Petani belum menambahkan rincian deskripsi spesifik. Hubungi kontak petani untuk informasi varietas, tanggal panen, atau pengiriman.' }}
              </div>
            </div>

            <!-- Order via WhatsApp Action Button -->
            <div class="pt-4 border-t border-slate-100">
              @if($produk->is_stok_habis)
                <button type="button" disabled class="w-full py-3.5 px-5 rounded-xl bg-slate-100 text-slate-400 font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2 border border-slate-200">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                  <span>Stok Produk Sedang Habis</span>
                </button>
                <p class="text-[11px] text-slate-400 text-center mt-2">Pemesanan dinonaktifkan sementara hingga petani memperbarui stok.</p>
              @elseif($waLink)
                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2.5 py-3.5 px-6 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-sm sm:text-base shadow-sm hover:shadow-md transition-all">
                  <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.053-.984-.047-.369-.105-.845-.262-1.488-.539-1.428-.616-2.378-2.033-2.457-2.14-.078-.106-.576-.767-.576-1.464 0-.698.362-1.042.491-1.185.129-.143.282-.179.376-.179.094 0 .188.001.27.006.088.004.205-.034.321.246.12.288.409 1.002.445 1.076.036.074.06.16.012.257-.048.096-.073.155-.144.24-.072.084-.15.187-.215.251-.072.072-.148.151-.064.296.084.144.374.618.802 1.001.551.493 1.015.646 1.159.718.144.072.228.06.312-.036.084-.096.36-419.456-.563.096-.144.192-.12.324-.072.132.048.841.396.985.468.144.072.24.108.276.168.036.06.036.348-.108.753z"/>
                  </svg>
                  <span>Pesan via WhatsApp Petani</span>
                </a>
                <p class="text-[11px] text-slate-400 text-center mt-2">
                  Terhubung langsung ke petani. Pembayaran dan pengiriman dinegosiasikan bersama.
                </p>
              @else
                <div class="bg-amber-50 rounded-xl p-3.5 border border-amber-200 text-amber-800 text-xs">
                  <p class="font-bold">Kontak WhatsApp Belum Diaktifkan untuk Publik</p>
                  <p class="mt-0.5">Petani belum membuka kontak publik. Silakan kunjungi kelompok tani terkait untuk pemesanan langsung.</p>
                </div>
              @endif
            </div>

          </div>

          <!-- Seller Profile Card Clean -->
          <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-3">Informasi Penjual</span>
            
            <div class="flex items-start gap-3.5">
              <!-- Seller Avatar -->
              <div class="w-12 h-12 rounded-xl bg-pawon-50 text-pawon-800 font-extrabold text-base flex items-center justify-center shrink-0 border border-pawon-200">
                @if($produk->pengguna?->foto_profil)
                  <img src="{{ $produk->pengguna->foto_profil }}" alt="{{ $produk->pengguna->nama }}" class="w-full h-full object-cover rounded-xl">
                @else
                  {{ strtoupper(substr($produk->pengguna?->nama ?: 'P', 0, 1)) }}
                @endif
              </div>

              <!-- Seller Metadata -->
              <div class="flex-grow min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <h4 class="text-sm sm:text-base font-bold text-slate-900 truncate">
                    {{ $produk->pengguna?->nama ?: 'Petani Anggota' }}
                  </h4>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Terverifikasi
                  </span>
                </div>

                <div class="mt-1 space-y-0.5 text-xs text-slate-600">
                  <p class="font-medium text-slate-800 truncate">
                    Kelompok Tani: {{ $produk->pengguna?->kelompokTani?->nama_kelompok ?: 'Kelompok Tani Binaan' }}
                  </p>
                  <p class="text-slate-400 truncate">
                    Lokasi: {{ $produk->pengguna?->lokasi_nama ?: ($produk->pengguna?->kelompokTani?->alamat ?: 'Kabupaten Banyumas') }}
                  </p>
                </div>

                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                  <a href="{{ route('marketplace.penjual', $produk->id_pengguna) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-pawon-700 hover:text-pawon-800 transition-colors">
                    <span>Lihat Semua Produk Penjual Ini</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

      <!-- Other Products from this Seller -->
      @if($produkLain->isNotEmpty())
        <div class="mt-12 pt-8 border-t border-slate-200">
          <div class="flex items-center justify-between mb-5">
            <div>
              <h3 class="text-base sm:text-lg font-bold text-slate-900">Produk Lain dari Penjual Ini</h3>
              <p class="text-xs text-slate-500">Komoditas panen lainnya yang ditawarkan petani bersangkutan.</p>
            </div>
            <a href="{{ route('marketplace.penjual', $produk->id_pengguna) }}" class="text-xs font-semibold text-pawon-700 hover:text-pawon-800 transition-colors">
              Lihat Profil Penjual &rarr;
            </a>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3.5 sm:gap-4">
            @foreach($produkLain as $item)
              <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden shadow-2xs hover:shadow-md transition-all flex flex-col group">
                <a href="{{ route('marketplace.detail', $item->id_produk) }}" class="relative aspect-square bg-slate-50 block overflow-hidden">
                  @if($item->foto_produk)
                    <img src="{{ $item->foto_produk }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                  @else
                    <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold text-2xl">
                      🌾
                    </div>
                  @endif
                </a>
                <div class="p-3 flex flex-col flex-grow justify-between">
                  <a href="{{ route('marketplace.detail', $item->id_produk) }}" class="text-xs font-semibold text-slate-900 hover:text-pawon-700 transition-colors line-clamp-1">
                    {{ $item->nama_produk }}
                  </a>
                  <div class="mt-1.5 text-xs sm:text-sm font-extrabold text-pawon-800">
                    {{ $item->harga_formatted }}
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

    </div>
  </section>

  <!-- Interactive script for Copy Product Link -->
  <script>
    function copyProductLink() {
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(window.location.href).then(() => {
          alert('Tautan produk berhasil disalin!');
        });
      } else {
        const tempInput = document.createElement('input');
        tempInput.value = window.location.href;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        alert('Tautan produk berhasil disalin!');
      }
    }
  </script>
@endsection
