<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Komoditas;
use App\Models\Panduan;
use App\Models\Tip;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EdukasiController extends Controller
{
    /** Menampilkan seluruh konten edukasi (Tips, Panduan, dan Artikel) yang dipublikasikan. */
    public function indexSemua(Request $request)
    {
        $tips = $this->applyFilters(Tip::with('komoditas')->where('status', 'Publik'), $request)
            ->get()
            ->map(function (Tip $item) {
                $item->education_type = 'Tips';

                return $item;
            });

        $panduan = $this->applyFilters(Panduan::with('komoditas')->where('status', 'Publik'), $request)
            ->get()
            ->map(function (Panduan $item) {
                $item->education_type = 'Panduan';

                return $item;
            });

        $artikel = $this->applyFilters(Artikel::with('komoditas')->where('status', 'Publik'), $request)
            ->get()
            ->map(function (Artikel $item) {
                $item->education_type = 'Artikel';

                return $item;
            });

        $items = $tips
            ->concat($panduan)
            ->concat($artikel)
            ->sortByDesc(fn ($item) => $item->tanggal ?? $item->created_at)
            ->values();

        $type = 'Semua Edukasi';
        $filterData = $this->getFilterOptions();

        return view('public.edukasi.index', array_merge(compact('items', 'type'), $filterData));
    }

    /** Menampilkan seluruh tips yang sudah dipublikasikan. */
    public function indexTips(Request $request)
    {
        $items = $this->applyFilters(Tip::with('komoditas')->where('status', 'Publik'), $request)
            ->orderByRaw('COALESCE(tanggal, created_at) DESC')
            ->get();

        $type = 'Tips';
        $filterData = $this->getFilterOptions();

        return view('public.edukasi.index', array_merge(compact('items', 'type'), $filterData));
    }

    /** Menampilkan seluruh artikel yang sudah dipublikasikan. */
    public function indexArtikel(Request $request)
    {
        $items = $this->applyFilters(Artikel::with('komoditas')->where('status', 'Publik'), $request)
            ->orderByRaw('COALESCE(tanggal, created_at) DESC')
            ->get();

        $type = 'Artikel';
        $filterData = $this->getFilterOptions();

        return view('public.edukasi.index', array_merge(compact('items', 'type'), $filterData));
    }

    /** Menampilkan seluruh panduan yang sudah dipublikasikan. */
    public function indexPanduan(Request $request)
    {
        $items = $this->applyFilters(Panduan::with('komoditas')->where('status', 'Publik'), $request)
            ->orderByRaw('COALESCE(tanggal, created_at) DESC')
            ->get();

        $type = 'Panduan';
        $filterData = $this->getFilterOptions();

        return view('public.edukasi.index', array_merge(compact('items', 'type'), $filterData));
    }

    private function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('q')) {
            $search = trim((string) $request->query('q'));
            $operator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function (Builder $q) use ($search, $operator) {
                $q->where('judul', $operator, "%{$search}%")
                    ->orWhere('ringkasan', $operator, "%{$search}%")
                    ->orWhere('kategori', $operator, "%{$search}%")
                    ->orWhereHas('komoditas', fn (Builder $kom) => $kom->where('nama_komoditas', $operator, "%{$search}%"));
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', trim((string) $request->query('kategori')));
        }

        if ($request->filled('komoditas')) {
            $query->where('komoditas_id', trim((string) $request->query('komoditas')));
        }

        return $query;
    }

    /** @return array{kategoriOptions: Collection<int, string>, komoditasOptions: Collection<int, Komoditas>} */
    private function getFilterOptions(): array
    {
        $kategoriOptions = collect()
            ->concat(Tip::where('status', 'Publik')->whereNotNull('kategori')->pluck('kategori'))
            ->concat(Panduan::where('status', 'Publik')->whereNotNull('kategori')->pluck('kategori'))
            ->concat(Artikel::where('status', 'Publik')->whereNotNull('kategori')->pluck('kategori'))
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $komoditasOptions = Komoditas::orderBy('nama_komoditas')->get(['id_komoditas', 'nama_komoditas']);

        return compact('kategoriOptions', 'komoditasOptions');
    }

    public function showTip(string $id_tips)
    {
        $konten = Tip::with('komoditas')
            ->where('status', 'Publik')
            ->where('id_tips', $id_tips)
            ->firstOrFail();

        $jenis = 'Tips';

        return view('public.edukasi.detail', compact('konten', 'jenis'));
    }

    public function showArtikel(string $id_artikel)
    {
        $konten = Artikel::with('komoditas')
            ->where('status', 'Publik')
            ->where('id_artikel', $id_artikel)
            ->firstOrFail();

        $jenis = 'Artikel';

        return view('public.edukasi.detail', compact('konten', 'jenis'));
    }

    public function showPanduan(string $slug)
    {
        $konten = Panduan::with('komoditas')
            ->where('status', 'Publik')
            ->where('slug', $slug)
            ->firstOrFail();

        $jenis = 'Panduan';

        return view('public.edukasi.detail', compact('konten', 'jenis'));
    }
}
