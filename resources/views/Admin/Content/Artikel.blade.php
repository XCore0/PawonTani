@extends('Admin.Layout._layout')

@section('title', 'Manajemen Artikel')

@section('content')
<div class="space-y-6" data-article-admin-page>
  @if(session('success'))
    <div id="article-flash" class="flex items-start justify-between gap-4 rounded-2xl border border-stone-300 bg-[#EBF6E0] px-4 py-3 text-sm text-[#2F6D20]">
      <div class="flex items-start gap-2"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0"></i><span>{{ session('success') }}</span></div>
      <button type="button" onclick="document.getElementById('article-flash')?.remove()" class="rounded-lg p-1 text-[#4A6030] hover:bg-white"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
  @endif



  <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div class="flex items-start gap-3">
      <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#EBF6E0] text-[#4D9830]">
        <i data-lucide="newspaper" class="h-5 w-5"></i>
      </div>
      <div>
        <h1 class="text-xl font-extrabold tracking-tight text-[#1A2D10] sm:text-2xl">Manajemen Artikel</h1>
        <p class="mt-1 text-xs font-medium text-stone-500">Kelola tips praktis, panduan cepat, dan trik budidaya pertanian.</p>
      </div>
    </div>

    <button type="button" onclick="openArtikelModal()"
      class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-[#4D9830] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-all hover:bg-[#3D8024] cursor-pointer active:scale-95">
      <i data-lucide="plus" class="h-4 w-4 stroke-[2.5]"></i>
      <span>Tambah Artikel</span>
    </button>
  </div>

  <div class="flex flex-wrap gap-2">
    <div class="flex items-center gap-2 rounded-lg bg-[#FFF4D6] px-3.5 py-2.5 text-xs text-[#4A6030]">
      <strong class="text-lg leading-none text-[#D97706]">{{ $stats['total'] }}</strong>
      <span>Total Artikel</span>
    </div>
    <div class="flex items-center gap-2 rounded-lg bg-[#DFF7E7] px-3.5 py-2.5 text-xs text-[#287442]">
      <strong class="text-lg leading-none text-[#237A3B]">{{ $stats['publik'] }}</strong>
      <span>Publik</span>
    </div>
    <div class="flex items-center gap-2 rounded-lg bg-[#FFF4D6] px-3.5 py-2.5 text-xs text-[#8A5A0A]">
      <strong class="text-lg leading-none text-[#8A5A0A]">{{ $stats['draft'] }}</strong>
      <span>Draft</span>
    </div>
  </div>

  <div class="overflow-hidden rounded-[20px] border border-stone-200 bg-white shadow-sm">
    <!-- Filter Toolbar -->
    <div class="flex flex-col gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between border-b border-stone-100">
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <div class="relative">
          <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-500"></i>
          <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul artikel..."
            class="h-9 w-full rounded-lg border border-stone-300 bg-white pl-9 pr-3 text-xs text-slate-700 outline-none transition focus:border-[#4D9830] focus:ring-2 focus:ring-[#4D9830]/20 sm:w-56">
        </div>

        <select name="kategori" class="h-9 rounded-lg border border-stone-300 bg-white px-3 text-xs text-slate-700 outline-none focus:border-[#4D9830] transition cursor-pointer">
          <option value="">Semua Kategori</option>
          @foreach(($kategoriOptions ?? collect()) as $kategori)
            <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
          @endforeach
        </select>

        <select name="status" class="h-9 rounded-lg border border-stone-300 bg-white px-3 text-xs text-slate-700 outline-none focus:border-[#4D9830] transition cursor-pointer">
          <option value="">Semua Status</option>
          <option value="Publik" @selected(request('status') === 'Publik')>Publik</option>
          <option value="Draft" @selected(request('status') === 'Draft')>Draft</option>
        </select>
      </div>

      <span class="text-xs text-stone-500">
        <strong class="font-bold text-[#1A2D10]">{{ $artikelList->total() }}</strong> artikel
      </span>
    </div>

    @if($artikelList->count())
      <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] border-collapse text-left text-xs" id="artikel-table">
          <thead>
            <tr class="bg-[#FAF9F5] border-b border-stone-200 text-[10px] font-bold uppercase tracking-wider text-stone-600">
              <th class="w-12 px-3 py-3 text-center">No</th>
              <th class="px-3 py-3">Judul & Inti Artikel</th>
              <th class="w-36 px-3 py-3">Kategori</th>
              <th class="w-36 px-3 py-3">Komoditas</th>
              <th class="w-28 px-3 py-3">Gambar</th>
              <th class="w-36 px-3 py-3">Tanggal</th>
              <th class="w-20 px-3 py-3 text-center">Status</th>
              <th class="w-48 px-3 py-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#E4F0D6]/70 text-[#4A6030]">
          @foreach($artikelList as $index => $artikel)
            <tr class="transition-colors hover:bg-stone-50/60 artikel-row"
                data-id="{{ $artikel->id_artikel }}"
                data-title="{{ strtolower($artikel->judul) }}"
                data-category="{{ $artikel->kategori }}"
                data-komoditas-id="{{ $artikel->komoditas_id ?? '' }}"
                data-commodity="{{ strtolower($artikel->komoditas?->nama_komoditas ?? 'Semua Komoditas') }}"
                data-raw-commodity="{{ $artikel->komoditas?->nama_komoditas ?? 'Semua Komoditas' }}"
                data-status="{{ $artikel->status }}"
                data-raw-title="{{ $artikel->judul }}"
                data-raw-excerpt="{{ $artikel->ringkasan }}"
                data-raw-content="{{ $artikel->isi }}"
                data-raw-image="{{ $artikel->gambar }}"
                data-image-url="{{ $artikel->gambar ? asset($artikel->gambar) : '' }}"
                data-raw-date="{{ $artikel->tanggal ? $artikel->tanggal->format('d M Y') : 'Draft' }}"
                data-raw-created-at="{{ $artikel->created_at ? $artikel->created_at->format('d M Y') : '-' }}">
              <td class="px-3 py-3.5 text-center text-stone-500 font-medium">{{ $artikelList->firstItem() + $index }}</td>
              <td class="px-3 py-3.5">
                <div class="max-w-[340px]">
                  <p class="font-bold text-[#1A2D10] line-clamp-1 hover:text-[#4D9830] transition-colors cursor-pointer"
                     onclick="openDetailArtikelModal(this.closest('tr'))"
                     title="{{ $artikel->judul }}">
                    {{ $artikel->judul }}
                  </p>
                  <p class="mt-1 line-clamp-1 text-[11px] text-[#6B7F5B] flex items-center gap-1" title="{{ $artikel->ringkasan }}">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#4D9830] shrink-0"></span>
                    <span>{{ $artikel->ringkasan }}</span>
                  </p>
                </div>
              </td>
              <td class="px-3 py-3.5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#EBF6E0] text-[#4D9830] border border-stone-300">
                  <i data-lucide="newspaper" class="h-3 w-3 shrink-0"></i>
                  <span>{{ $artikel->kategori }}</span>
                </span>
              </td>
              <td class="px-3 py-3.5">
                <div class="flex items-center gap-1.5 text-[11px]">
                  <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#EBF6E0] text-[#4D9830]">
                    <i data-lucide="sprout" class="h-3.5 w-3.5"></i>
                  </span>
                  <span class="font-semibold text-[#1A2D10]">{{ $artikel->komoditas?->nama_komoditas ?? 'Semua Komoditas' }}</span>
                </div>
              </td>
              <td class="px-3 py-3.5">
                <div class="flex items-center gap-2">
                  @if($artikel->gambar)
                    <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" class="h-8 w-8 shrink-0 rounded-md object-cover border border-stone-300">
                  @else
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#FFF4D6] text-[#D97706] border border-[#F6E0B0]">
                      <i data-lucide="image" class="h-4 w-4"></i>
                    </span>
                  @endif
                  <span class="max-w-16 truncate text-[10px] font-mono text-stone-500" title="{{ basename($artikel->gambar ?? '') }}">
                    {{ $artikel->gambar ? basename($artikel->gambar) : '-' }}
                  </span>
                </div>
              </td>
              <td class="px-3 py-3.5">
                @if($artikel->tanggal)
                  <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-medium text-slate-700">
                    <i data-lucide="calendar" class="h-3 w-3 text-[#4D9830]"></i>
                    <span>{{ $artikel->tanggal->format('d M Y') }}</span>
                  </span>
                @else
                  <span class="font-mono text-[11px] text-stone-500">-</span>
                @endif
              </td>
              <td class="px-3 py-3.5 text-center">
                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $artikel->status === 'Publik' ? 'bg-[#DFF7E7] text-[#287442]' : 'bg-[#FFF4B8] text-[#8A5A0A]' }}">
                  {{ $artikel->status }}
                </span>
              </td>
              <td class="px-3 py-3.5 text-center">
                <div class="flex items-center justify-center gap-1">
                  <button type="button" onclick="openDetailArtikelModal(this.closest('tr'))"
                    class="inline-flex items-center gap-1 rounded-lg bg-[#EAF5DE] px-2.5 py-1.5 text-[10px] font-bold text-[#4D9830] hover:bg-[#DDF0CC] transition cursor-pointer"
                    title="Lihat Rincian Artikel">
                    <i data-lucide="eye" class="h-3 w-3"></i>
                    <span>Detail</span>
                  </button>
                  <button type="button" class="js-edit-artikel inline-flex items-center gap-1 rounded-lg bg-[#FFF4B8] px-2.5 py-1.5 text-[10px] font-bold text-[#8A5A0A] hover:bg-[#FFEFA0] transition cursor-pointer"
                    title="Ubah Data Artikel"
                    data-artikel="{{ json_encode([
                      'id' => $artikel->id_artikel,
                      'judul' => $artikel->judul,
                      'kategori' => $artikel->kategori,
                      'komoditas_id' => $artikel->komoditas_id,
                      'ringkasan' => $artikel->ringkasan,
                      'isi' => $artikel->isi,
                      'tanggal' => optional($artikel->tanggal)->format('Y-m-d'),
                      'status' => $artikel->status,
                      'gambar' => $artikel->gambar ? asset($artikel->gambar) : null,
                      'action' => route('admin.edukasi.artikel.update', $artikel),
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}">
                    <i data-lucide="edit-3" class="h-3 w-3"></i>
                    <span>Edit</span>
                  </button>
                  <button type="button" class="js-delete-artikel inline-flex items-center gap-1 rounded-lg bg-[#FFE1E1] px-2.5 py-1.5 text-[10px] font-bold text-[#C24141] hover:bg-[#FFD2D2] transition cursor-pointer"
                    title="Hapus Artikel"
                    data-delete-action="{{ route('admin.edukasi.artikel.destroy', $artikel) }}" data-delete-title="{{ $artikel->judul }}">
                    <i data-lucide="trash-2" class="h-3 w-3"></i>
                    <span>Hapus</span>
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
      <div class="border-t border-stone-200 px-4 py-3">{{ $artikelList->links() }}</div>
    @else
      <tr id="artikel-empty-row">
        <td colspan="8" class="px-4 py-12 text-center text-xs text-stone-500">
          <div class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-stone-50 text-stone-500">
            <i data-lucide="newspaper" class="h-6 w-6"></i>
          </div>
          <p class="font-semibold text-slate-600">Belum ada artikel pertanian yang tersimpan di database.</p>
          <p class="mt-1 text-[11px] text-stone-500">Klik tombol "+ Tambah Artikel" untuk membuat artikel pertama.</p>
        </td>
      </tr>
    @endif
  </div>
</div>

<!-- MODAL TAMBAH / EDIT ARTIKEL: mengikuti pola modal Tips -->
<div id="modal-artikel" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4 transition-opacity">
  <div id="modal-artikel-container" class="w-full max-w-xl rounded-2xl bg-white shadow-2xl border border-stone-200 overflow-hidden flex flex-col max-h-[90vh]">
    <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 bg-stone-50">
      <div class="flex items-center gap-2.5">
        <div id="artikel-modal-icon-box" class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#EBF6E0] text-[#4D9830]">
          <i id="artikel-modal-icon" data-lucide="file-plus-2" class="h-4 w-4"></i>
        </div>
        <div>
          <h3 id="artikel-modal-title" class="text-sm font-bold text-[#1A2D10]">Tambah Artikel</h3>
          <p id="artikel-modal-subtitle" class="text-[11px] text-stone-500">Simpan artikel edukasi ke database</p>
        </div>
      </div>
      <button type="button" onclick="closeArtikelModal()" class="rounded-lg p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <form id="form-artikel-modal" action="{{ route('admin.edukasi.artikel.store') }}" method="POST" enctype="multipart/form-data" class="overflow-y-auto p-5 space-y-4 text-xs">
      @csrf
      <input type="hidden" name="_method" id="artikel-form-method" value="POST">
      <input type="hidden" name="id_artikel" id="artikel-form-id" value="">

      @if($errors->any())
        <div id="artikel-modal-errors" class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
          <div class="flex items-center gap-2 font-bold text-red-900">
            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0"></i>
            <span>Gagal menyimpan data. Periksa kesalahan berikut:</span>
          </div>
          <ul class="list-disc list-inside pl-6 text-red-700 space-y-0.5 text-[11px]">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div>
        <label class="block font-semibold text-[#1A2D10] mb-1">Judul Artikel <span class="text-red-500">*</span></label>
        <input type="text" name="judul" id="artikel-judul" required minlength="5" maxlength="255" placeholder="Contoh: 5 Tips Mengatasi Hama Wereng Alami"
          class="w-full h-9 rounded-lg border border-stone-300 px-3 text-xs text-slate-800 outline-none focus:border-[#4D9830] focus:ring-2 focus:ring-[#4D9830]/20">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-[#1A2D10] mb-1">Kategori <span class="text-red-500">*</span></label>
          <select name="kategori" id="artikel-kategori" required class="w-full h-9 rounded-lg border border-stone-300 px-3 text-xs text-slate-800 outline-none focus:border-[#4D9830]">
            <option value="">Pilih Kategori</option>
            @foreach($kategoriOptions as $kategori)
              <option value="{{ $kategori }}">{{ $kategori }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <div class="flex items-center justify-between mb-1">
            <label class="block font-semibold text-[#1A2D10]">Komoditas Sasaran</label>
            <button type="button" id="btn-tambah-komoditas-artikel" class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#4D9830] hover:text-[#3d7a26] transition-colors cursor-pointer">
              <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
              <span>+ Tambah Baru</span>
            </button>
          </div>
          <select name="komoditas_id" id="artikel-komoditas" class="w-full h-9 rounded-lg border border-stone-300 px-3 text-xs text-slate-800 outline-none focus:border-[#4D9830]">
            <option value="">Semua Komoditas (Umum)</option>
            @php
              $categoryIcons = [
                'Tanaman Pangan' => '🌾',
                'Hortikultura & Sayuran' => '🌶️',
                'Buah-buahan' => '🍉',
                'Perkebunan & Rempah' => '☕',
              ];
            @endphp
            @foreach($komoditasOptions as $categoryName => $items)
              <optgroup label="{{ ($categoryIcons[$categoryName] ?? '🌱') . ' ' . $categoryName }}" data-kategori="{{ $categoryName }}">
                @foreach($items as $komoditas)
                  <option value="{{ $komoditas->id_komoditas }}">{{ $komoditas->nama_komoditas }}</option>
                @endforeach
              </optgroup>
            @endforeach
          </select>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between gap-3 mb-1">
          <label class="block font-semibold text-[#1A2D10]">Ringkasan <span class="text-red-500">*</span></label>
          <span id="artikel-ringkasan-count" class="text-[10px] text-stone-500">0/1000</span>
        </div>
        <textarea name="ringkasan" id="artikel-ringkasan" rows="2" required minlength="10" maxlength="1000" placeholder="Tuliskan rangkuman artikel yang langsung bisa dipraktikkan petani..."
          class="w-full rounded-lg border border-stone-300 p-2.5 text-xs text-slate-800 outline-none focus:border-[#4D9830]"></textarea>
      </div>

      <div>
        <div class="flex items-center justify-between gap-3 mb-1">
          <label class="block font-semibold text-[#1A2D10]">Isi Artikel <span class="text-red-500">*</span></label>
          <span id="artikel-isi-count" class="text-[10px] text-stone-500">0 karakter</span>
        </div>
        <textarea name="isi" id="artikel-isi" rows="4" required minlength="20" placeholder="1. Siapkan bahan...&#10;2. Aplikasikan di sore hari...&#10;3. Ulangi tiap 5 hari..."
          class="w-full rounded-lg border border-stone-300 p-2.5 text-xs text-slate-800 outline-none focus:border-[#4D9830]"></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-[#1A2D10] mb-1">Upload File Gambar Ilustrasi</label>
          <input type="file" name="gambar" id="artikel-gambar" accept=".jpg,.jpeg,.png,.webp,.svg,image/*"
            class="w-full rounded-lg border border-stone-300 p-1.5 text-xs text-slate-700 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EBF6E0] file:text-[#4D9830] hover:file:bg-[#dff0cc] cursor-pointer">
          <p class="mt-0.5 text-[10px] text-stone-500">Format: JPG, JPEG, PNG, WEBP, SVG (Maks 2MB)</p>
          <div id="artikel-current-image" class="mt-2 hidden items-center gap-2">
            <img id="artikel-current-image-preview" src="" alt="Gambar artikel" class="h-12 w-16 rounded-lg object-cover border border-stone-200">
            <span class="text-[10px] text-[#6B7F5B]">Gambar saat ini. Upload baru untuk mengganti.</span>
          </div>
        </div>
        <div>
          <label class="block font-semibold text-[#1A2D10] mb-1">Status Publikasi <span class="text-red-500">*</span></label>
          <select name="status" id="artikel-status" required class="w-full h-9 rounded-lg border border-stone-300 px-3 text-xs text-slate-800 outline-none focus:border-[#4D9830]">
            <option value="Draft">Draft</option>
            <option value="Publik">Publik</option>
          </select>
        </div>
      </div>

      <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
        <button type="button" onclick="closeArtikelModal()"
          class="rounded-xl border border-stone-300 px-4 py-2 text-xs font-semibold text-[#4A6030] hover:bg-stone-50 transition cursor-pointer">
          Batal
        </button>
        <button id="artikel-submit-button" type="submit"
          class="inline-flex items-center gap-1.5 rounded-xl bg-[#4D9830] px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-[#3D8024] transition cursor-pointer">
          <i data-lucide="check" class="h-3.5 w-3.5"></i>
          <span>Simpan Artikel</span>
        </button>
      </div>
    </form>
  </div>
</div>

<div id="modal-tambah-komoditas-artikel" class="fixed inset-0 z-[60] hidden flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4 transition-opacity">
  <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl border border-stone-300 overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 bg-stone-50 border-b border-stone-300">
      <div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-lg bg-[#EBF6E0] text-[#4D9830] flex items-center justify-center"><i data-lucide="sprout" class="w-4 h-4"></i></div><div><h3 class="font-bold text-sm text-[#1A2D10]">Tambah Tanaman Baru</h3><p class="text-[11px] text-stone-500">Daftarkan komoditas tanaman budidaya baru</p></div></div>
      <button type="button" id="close-tambah-komoditas-artikel" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer"><i data-lucide="x" class="w-4 h-4"></i></button>
    </div>
    <form id="form-tambah-komoditas-artikel" class="p-5 space-y-4 text-xs">
      @csrf
      <div id="komoditas-artikel-error" class="hidden p-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs"></div>
      <div>
        <label class="block font-semibold text-[#1A2D10] mb-1">Nama Tanaman / Komoditas <span class="text-red-500">*</span></label>
        <input type="text" name="nama_komoditas" required
          pattern="[a-zA-ZÀ-öø-ÿ\-\/]+(\s[a-zA-ZÀ-öø-ÿ\-\/]+)*"
          title="Nama komoditas hanya boleh berisi huruf, tanda hubung (-), dan garis miring (/)."
          placeholder="Contoh: Padi Sawah, Cabai/Lombok, Kacang-kacangan"
          oninput="this.value = this.value.replace(/[^a-zA-ZÀ-öø-ÿ\s\-\/]/g, '')"
          class="w-full h-9 rounded-lg border border-stone-300 px-3 text-xs text-slate-800 outline-none focus:border-[#4D9830] focus:ring-2 focus:ring-[#4D9830]/20">
        <p class="mt-1 text-[10px] text-stone-500">Hanya huruf, tanda hubung <span class="font-mono font-bold">-</span>, dan garis miring <span class="font-mono font-bold">/</span> yang diperbolehkan.</p>
      </div>
      <div><label class="block font-semibold text-[#1A2D10] mb-1">Kelompok Tanaman <span class="text-red-500">*</span></label><select name="kategori" required class="w-full h-9 rounded-lg border border-stone-300 px-3 text-xs text-slate-800 outline-none focus:border-[#4D9830]"><option value="Tanaman Pangan">🌾 Tanaman Pangan</option><option value="Hortikultura & Sayuran" selected>🌶️ Hortikultura & Sayuran</option><option value="Buah-buahan">🍉 Buah-buahan</option><option value="Perkebunan & Rempah">☕ Perkebunan & Rempah</option></select></div>
      <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100"><button type="button" id="cancel-tambah-komoditas-artikel" class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium cursor-pointer">Batal</button><button type="submit" id="submit-tambah-komoditas-artikel" class="h-9 px-4 rounded-lg bg-[#4D9830] hover:bg-[#3d7a26] text-white font-medium flex items-center gap-1.5 cursor-pointer"><i data-lucide="check" class="w-3.5 h-3.5"></i><span>Simpan Tanaman</span></button></div>
    </form>
  </div>
</div>

<!-- MODAL KONFIRMASI HAPUS ARTIKEL -->
<div id="modal-delete-artikel" class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
  <div id="modal-delete-artikel-container" class="w-full max-w-md overflow-hidden rounded-[22px] border border-stone-200 bg-white shadow-2xl animate-in fade-in zoom-in-95 duration-200">
    <div class="border-b border-stone-200 bg-stone-50 px-5 py-4 sm:px-6">
      <div class="flex items-start gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-red-100 bg-red-50 text-red-600">
          <i data-lucide="alert-triangle" class="h-5 w-5"></i>
        </div>
        <div class="min-w-0 flex-1">
          <h3 class="text-base font-bold text-[#1A2D10]">Hapus Artikel?</h3>
          <p class="mt-0.5 text-xs text-stone-500">Konfirmasi penghapusan artikel dari sistem.</p>
        </div>
        <button type="button" onclick="closeDeleteArtikelModal()" class="rounded-lg p-1 text-slate-400 transition hover:bg-white hover:text-slate-700" aria-label="Tutup">
          <i data-lucide="x" class="h-5 w-5"></i>
        </button>
      </div>
    </div>

    <div class="px-5 py-5 sm:px-6">
      <p class="text-sm leading-6 text-slate-600">Apakah kamu yakin ingin menghapus artikel:</p>
      <div class="mt-3 rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-3">
        <p id="delete-artikel-title" class="line-clamp-2 text-sm font-bold text-[#1A2D10]"></p>
      </div>
      <div class="mt-3 flex items-start gap-2 rounded-xl border border-red-100 bg-red-50/70 px-3 py-2.5 text-[11px] leading-5 text-red-700">
        <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-red-500"></i>
        <span>Tindakan ini tidak dapat dibatalkan. Data artikel dan gambar yang dikelola aplikasi akan dihapus.</span>
      </div>

      <form id="form-delete-artikel" method="POST" class="mt-5 flex items-center justify-end gap-2.5">
        @csrf
        @method('DELETE')
        <button type="button" onclick="closeDeleteArtikelModal()" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-xs font-semibold text-[#4A6030] transition hover:bg-stone-50">Batal</button>
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-red-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-red-500/20 transition hover:bg-red-700">
          <i data-lucide="trash-2" class="h-4 w-4"></i>Ya, Hapus
        </button>
      </form>
    </div>
  </div>
</div>

<!-- MODAL DETAIL ARTIKEL -->
<div id="modal-detail-artikel" class="fixed inset-0 z-[85] hidden items-center justify-center bg-slate-900/50 p-3 backdrop-blur-xs sm:p-4">
  <div class="w-full max-w-xl rounded-2xl bg-white shadow-2xl border border-stone-200 overflow-hidden flex flex-col max-h-[90vh]">
    <div class="flex shrink-0 items-center justify-between border-b border-stone-200 bg-stone-50 px-5 py-4 sm:px-6">
      <div class="flex items-center gap-2.5">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EBF6E0] text-[#4D9830]"><i data-lucide="lightbulb" class="h-4 w-4"></i></div>
        <div>
          <h3 class="text-base font-bold text-[#1A2D10]">Rincian Artikel</h3>
          <p class="text-xs text-stone-500">Informasi lengkap artikel pertanian</p>
        </div>
      </div>
      <button type="button" onclick="closeDetailArtikelModal()" class="rounded-lg p-1 text-slate-400 transition-colors hover:bg-white hover:text-slate-700" aria-label="Tutup"><i data-lucide="x" class="h-5 w-5"></i></button>
    </div>

    <div class="overflow-y-auto p-5 space-y-4 text-xs">
      <div class="flex flex-wrap items-center gap-2">
        <span id="detail-artikel-kategori" class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-bold bg-[#EBF6E0] text-[#4D9830]"></span>
        <span id="detail-artikel-status" class="rounded-full px-2.5 py-1 text-[10px] font-bold"></span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-50 border border-stone-200 px-2.5 py-1 text-[10px] text-[#4A6030]">
          <i data-lucide="calendar" class="h-3 w-3 text-[#4D9830]"></i>
          <span class="font-medium text-[#6B7F5B]">Tanggal:</span>
          <span id="detail-artikel-tanggal" class="font-mono font-semibold text-[#1A2D10]">-</span>
        </span>
      </div>
      <h3 id="detail-artikel-judul" class="text-base sm:text-lg font-extrabold text-[#1A2D10] leading-snug"></h3>
      <div class="flex flex-wrap gap-4 p-3 rounded-xl bg-stone-50 border border-stone-200 text-[11px]">
        <div><span class="text-stone-500 block text-[10px]">Komoditas Sasaran:</span><strong id="detail-artikel-komoditas" class="text-[#1A2D10] font-semibold"></strong></div>
        <div><span class="text-stone-500 block text-[10px]">Berkas Gambar:</span><strong id="detail-artikel-image-name" class="font-mono text-[#4A6030]"></strong></div>
      </div>
      <div class="p-3.5 rounded-xl bg-[#FFF9E6] border border-[#FFE7A3]">
        <div class="flex items-center gap-1.5 font-bold text-[#8A5A0A] text-xs mb-1"><i data-lucide="sparkles" class="h-3.5 w-3.5 text-[#D97706]"></i><span>Inti Artikel Praktis:</span></div>
        <p id="detail-artikel-ringkasan" class="text-[#4A6030] text-xs leading-relaxed"></p>
      </div>
      <div><h4 class="font-bold text-[#1A2D10] text-xs mb-2 flex items-center gap-1.5"><i data-lucide="list-checks" class="h-4 w-4 text-[#4D9830]"></i><span>Langkah-langkah & Isi Artikel:</span></h4><div id="detail-artikel-isi" class="whitespace-pre-line rounded-xl border border-stone-200 bg-white p-3.5 text-xs text-[#4A6030] leading-relaxed"></div></div>
    </div>

    <div class="flex items-center justify-end gap-2.5 border-t border-stone-200 bg-stone-50 px-5 py-3 sm:px-6">
      <button type="button" onclick="closeDetailArtikelModal()" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-xs font-bold text-[#4A6030] hover:bg-stone-50">Tutup</button>
      <button type="button" id="detail-artikel-btn-edit" class="inline-flex items-center gap-1.5 rounded-xl bg-[#4D9830] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#3D8024] transition cursor-pointer"><i data-lucide="edit-3" class="h-4 w-4"></i><span>Edit Artikel Ini</span></button>
    </div>
  </div>
</div>

<input type="hidden" id="artikel-store-url" value="{{ route('admin.edukasi.artikel.store') }}">
@if($errors->any())
<input type="hidden" id="artikel-old-id" value="{{ old('id_artikel') }}">
<input type="hidden" id="artikel-old-judul" value="{{ old('judul', '') }}">
<input type="hidden" id="artikel-old-kategori" value="{{ old('kategori', '') }}">
<input type="hidden" id="artikel-old-komoditas" value="{{ old('komoditas_id', '') }}">
<input type="hidden" id="artikel-old-status" value="{{ old('status', 'Draft') }}">
<input type="hidden" id="artikel-old-ringkasan" value="{{ old('ringkasan', '') }}">
<input type="hidden" id="artikel-old-isi" value="{{ old('isi', '') }}">
<input type="hidden" id="artikel-has-errors" value="1">
@endif

<script>
(function () {
  const modal = document.getElementById('modal-artikel');
  const form = document.getElementById('form-artikel-modal');
  const deleteModal = document.getElementById('modal-delete-artikel');
  const deleteForm = document.getElementById('form-delete-artikel');
  const deleteTitle = document.getElementById('delete-artikel-title');
  if (!modal || !form) return;

  const fields = {
    id: document.getElementById('artikel-form-id'),
    method: document.getElementById('artikel-form-method'),
    judul: document.getElementById('artikel-judul'),
    kategori: document.getElementById('artikel-kategori'),
    komoditas: document.getElementById('artikel-komoditas'),
    status: document.getElementById('artikel-status'),
    ringkasan: document.getElementById('artikel-ringkasan'),
    isi: document.getElementById('artikel-isi'),
    gambar: document.getElementById('artikel-gambar'),
    currentImage: document.getElementById('artikel-current-image'),
    currentImagePreview: document.getElementById('artikel-current-image-preview'),
    title: document.getElementById('artikel-modal-title'),
    subtitle: document.getElementById('artikel-modal-subtitle'),
    iconBox: document.getElementById('artikel-modal-icon-box'),
    icon: document.getElementById('artikel-modal-icon'),
    submit: document.getElementById('artikel-submit-button'),
    summaryCount: document.getElementById('artikel-ringkasan-count'),
    contentCount: document.getElementById('artikel-isi-count'),
  };

  const storeAction = document.getElementById('artikel-store-url').value;
  const defaultDate = new Date().toISOString().slice(0, 10);

  function setFieldValue(select, value) {
    if (!select) return;
    const normalized = value ?? '';
    const optionExists = Array.from(select.options).some(option => option.value === normalized);
    if (normalized && !optionExists) {
      const option = document.createElement('option');
      option.value = normalized;
      option.textContent = normalized;
      select.appendChild(option);
    }
    select.value = normalized;
  }

  function updateCounters() {
    fields.summaryCount.textContent = `${fields.ringkasan.value.length}/1000`;
    fields.contentCount.textContent = `${fields.isi.value.length} karakter`;
  }

  function resetImageState() {
    fields.gambar.value = '';
    fields.currentImage.classList.add('hidden');
    fields.currentImage.classList.remove('flex');
    fields.currentImagePreview.src = '';
  }

  window.openArtikelModal = function (artikel = null, isAutoRestore = false) {
    const modalErrors = document.getElementById('artikel-modal-errors');
    if (modalErrors && !isAutoRestore) {
      modalErrors.classList.add('hidden');
    }

    const editing = Boolean(artikel && artikel.id);
    form.reset();
    fields.id.value = editing ? artikel.id : '';
    fields.method.value = editing ? 'PUT' : 'POST';
    form.action = editing ? artikel.action : storeAction;

    fields.title.textContent = editing ? 'Edit Artikel' : 'Tambah Artikel';
    fields.subtitle.textContent = editing ? 'Perbarui informasi artikel yang tersimpan di database' : 'Simpan data artikel ke database';
    fields.iconBox.classList.toggle('bg-[#FFF4B8]', editing);
    fields.iconBox.classList.toggle('text-[#8A5A0A]', editing);
    fields.iconBox.classList.toggle('bg-[#EBF6E0]', !editing);
    fields.iconBox.classList.toggle('text-[#4D9830]', !editing);
    fields.icon.setAttribute('data-lucide', editing ? 'edit-3' : 'file-plus-2');
    fields.submit.querySelector('span').textContent = editing ? 'Perbarui Artikel' : 'Simpan Artikel';

    if (editing) {
      fields.judul.value = artikel.judul ?? '';
      setFieldValue(fields.kategori, artikel.kategori);
      setFieldValue(fields.komoditas, artikel.komoditas_id);
      fields.status.value = artikel.status ?? 'Draft';
      fields.ringkasan.value = artikel.ringkasan ?? '';
      fields.isi.value = artikel.isi ?? '';
      resetImageState();
      if (artikel.gambar) {
        fields.currentImage.classList.remove('hidden');
        fields.currentImage.classList.add('flex');
        fields.currentImagePreview.src = artikel.gambar;
      }
    } else {
      fields.status.value = 'Draft';
      resetImageState();
    }

    updateCounters();
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    requestAnimationFrame(() => fields.judul.focus());
    if (window.lucide) window.lucide.createIcons();
  };

  window.closeArtikelModal = function () {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  };

  window.closeDeleteArtikelModal = function () {
    if (!deleteModal) return;
    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  };

  // Detail Modal
  const detailModal = document.getElementById('modal-detail-artikel');
  let detailArtikelRow = null;

  window.openDetailArtikelModal = function (row) {
    if (!row || !detailModal) return;

    detailArtikelRow = row;
    const data = row.dataset;
    // Populate data
    document.getElementById('detail-artikel-judul').textContent = data.rawTitle || '';
    document.getElementById('detail-artikel-kategori').textContent = data.category || '';
    document.getElementById('detail-artikel-tanggal').textContent = data.rawDate || 'Draft';
    document.getElementById('detail-artikel-ringkasan').textContent = data.rawExcerpt || '';
    document.getElementById('detail-artikel-isi').textContent = data.rawContent || '';
    document.getElementById('detail-artikel-komoditas').textContent = data.rawCommodity || data.commodity || 'Semua Komoditas';
    document.getElementById('detail-artikel-image-name').textContent = data.rawImage || '-';

    // Status badge
    const statusBadge = document.getElementById('detail-artikel-status');
    statusBadge.textContent = data.status || 'Draft';
    statusBadge.className = 'rounded-full px-3 py-1 text-[10px] font-bold ' +
      (data.status === 'Publik' ? 'bg-[#DFF7E7] text-[#287442]' : 'bg-[#FFF4B8] text-[#8A5A0A]');

    // Show modal
    detailModal.classList.remove('hidden');
    detailModal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    if (window.lucide) window.lucide.createIcons();
  };

  window.closeDetailArtikelModal = function () {
    if (!detailModal) return;
    detailModal.classList.add('hidden');
    detailModal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  };

  if (detailModal) {
    detailModal.addEventListener('click', (event) => {
      if (event.target === detailModal) window.closeDetailArtikelModal();
    });
  }

  document.getElementById('detail-artikel-btn-edit')?.addEventListener('click', () => {
    const editButton = detailArtikelRow?.querySelector('.js-edit-artikel');
    if (!editButton) return;

    try {
      const artikel = JSON.parse(editButton.dataset.artikel || '{}');
      window.closeDetailArtikelModal();
      window.openArtikelModal(artikel);
    } catch (error) {
      console.error('Data edit artikel dari detail tidak valid:', error);
    }
  });

  function openDeleteArtikelModal(button) {
    if (!deleteModal || !deleteForm || !deleteTitle) return;
    deleteForm.action = button.dataset.deleteAction || '';
    deleteTitle.textContent = button.dataset.deleteTitle || 'artikel ini';
    deleteModal.classList.remove('hidden');
    deleteModal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    if (window.lucide) window.lucide.createIcons();
  }

  document.querySelectorAll('.js-edit-artikel').forEach((button) => {
    button.addEventListener('click', () => {
      try {
        const artikel = JSON.parse(button.dataset.artikel || '{}');
        window.openArtikelModal(artikel);
      } catch (error) {
        console.error('Data edit artikel tidak valid:', error);
      }
    });
  });

  document.querySelectorAll('.js-delete-artikel').forEach((button) => {
    button.addEventListener('click', () => openDeleteArtikelModal(button));
  });

  if (deleteModal) {
    deleteModal.addEventListener('click', (event) => {
      if (event.target === deleteModal) window.closeDeleteArtikelModal();
    });
  }

  const commodityModal = document.getElementById('modal-tambah-komoditas-artikel');
  const commodityForm = document.getElementById('form-tambah-komoditas-artikel');
  const commodityError = document.getElementById('komoditas-artikel-error');
  const commoditySelect = document.getElementById('artikel-komoditas');

  function closeCommodityModal() {
    commodityModal?.classList.add('hidden');
    commodityModal?.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  }

  document.getElementById('btn-tambah-komoditas-artikel')?.addEventListener('click', () => {
    commodityForm?.reset();
    commodityError?.classList.add('hidden');
    commodityModal?.classList.remove('hidden');
    commodityModal?.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    if (window.lucide) window.lucide.createIcons();
  });
  document.getElementById('close-tambah-komoditas-artikel')?.addEventListener('click', closeCommodityModal);
  document.getElementById('cancel-tambah-komoditas-artikel')?.addEventListener('click', closeCommodityModal);
  commodityModal?.addEventListener('click', (event) => {
    if (event.target === commodityModal) closeCommodityModal();
  });

  commodityForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const submitButton = document.getElementById('submit-tambah-komoditas-artikel');
    commodityError?.classList.add('hidden');
    submitButton.disabled = true;

    try {
      const response = await fetch('{{ route("admin.edukasi.komoditas.store") }}', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: new FormData(commodityForm),
      });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.message || (result.errors ? Object.values(result.errors).flat().join(', ') : 'Gagal menyimpan komoditas.'));
      }

      const newName = result.data.nama_komoditas;
      const newId = result.data.id_komoditas;
      const category = result.data.kategori;
      let optgroup = Array.from(commoditySelect.querySelectorAll('optgroup')).find((group) => (group.dataset.kategori || group.label || '').includes(category));
      if (!optgroup) {
        optgroup = document.createElement('optgroup');
        optgroup.label = category;
        optgroup.dataset.kategori = category;
        commoditySelect.appendChild(optgroup);
      }
      const option = document.createElement('option');
      option.value = newId;
      option.textContent = newName;
      optgroup.appendChild(option);
      commoditySelect.value = newId;
      commodityForm.reset();
      closeCommodityModal();
    } catch (error) {
      commodityError.textContent = error.message || 'Terjadi kesalahan koneksi.';
      commodityError.classList.remove('hidden');
    } finally {
      submitButton.disabled = false;
      if (window.lucide) window.lucide.createIcons();
    }
  });

  fields.summaryCount && fields.ringkasan.addEventListener('input', updateCounters);
  fields.contentCount && fields.isi.addEventListener('input', updateCounters);

  if (fields.gambar) {
    fields.gambar.addEventListener('change', function () {
      const file = this.files[0];
      if (!file) return;

      const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
      const fileExt = '.' + file.name.split('.').pop().toLowerCase();
      const allowedExts = ['.jpg', '.jpeg', '.png', '.webp', '.svg'];

      if (!allowedTypes.includes(file.type) && !allowedExts.includes(fileExt)) {
        alert('Format file tidak didukung! Format yang diperbolehkan hanya JPG, JPEG, PNG, WEBP, atau SVG.');
        this.value = '';
        return;
      }

      const maxSize = 2 * 1024 * 1024; // 2MB
      if (file.size > maxSize) {
        alert('Ukuran file gambar terlalu besar (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)! Maksimal ukuran yang diperbolehkan adalah 2 MB.');
        this.value = '';
        return;
      }

      const reader = new FileReader();
      reader.onload = (e) => {
        if (fields.currentImagePreview) fields.currentImagePreview.src = e.target.result;
        if (fields.currentImage) {
          fields.currentImage.classList.remove('hidden');
          fields.currentImage.classList.add('flex');
        }
      };
      reader.readAsDataURL(file);
    });
  }

  modal.addEventListener('click', function (event) {
    if (event.target === modal) window.closeArtikelModal();
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (!modal.classList.contains('hidden')) window.closeArtikelModal();
    if (deleteModal && !deleteModal.classList.contains('hidden')) window.closeDeleteArtikelModal();
    if (detailModal && !detailModal.classList.contains('hidden')) window.closeDetailArtikelModal();
    if (commodityModal && !commodityModal.classList.contains('hidden')) closeCommodityModal();
  });

  form.addEventListener('submit', function () {
    fields.submit.disabled = true;
    fields.submit.classList.add('opacity-70', 'cursor-not-allowed');
  });

  if (document.getElementById('artikel-has-errors')) {
    const oldArtikelId = document.getElementById('artikel-old-id')?.value;
    if (oldArtikelId) {
      const editButton = Array.from(document.querySelectorAll('.js-edit-artikel')).find(button => {
        try {
          const data = JSON.parse(button.dataset.artikel || '{}');
          return String(data.id) === String(oldArtikelId);
        } catch (e) {
          return false;
        }
      });
      if (editButton) {
        try {
          const artikel = JSON.parse(editButton.dataset.artikel || '{}');
          window.openArtikelModal(artikel, true);
        } catch (e) {
          window.openArtikelModal({ id: oldArtikelId, action: '{{ url("admin/edukasi/artikel") }}/' + oldArtikelId }, true);
        }
      } else {
        window.openArtikelModal({ id: oldArtikelId, action: '{{ url("admin/edukasi/artikel") }}/' + oldArtikelId }, true);
      }
    } else {
      window.openArtikelModal(null, true);
    }
    if (fields.judul) fields.judul.value = document.getElementById('artikel-old-judul')?.value || '';
    if (fields.kategori) setFieldValue(fields.kategori, document.getElementById('artikel-old-kategori')?.value || '');
    if (fields.komoditas) setFieldValue(fields.komoditas, document.getElementById('artikel-old-komoditas')?.value || '');
    if (fields.status) fields.status.value = document.getElementById('artikel-old-status')?.value || 'Draft';
    if (fields.ringkasan) fields.ringkasan.value = document.getElementById('artikel-old-ringkasan')?.value || '';
    if (fields.isi) fields.isi.value = document.getElementById('artikel-old-isi')?.value || '';
    updateCounters();
  }
})();
</script>
@endsection
