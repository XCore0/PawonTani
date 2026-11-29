<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PembelianSaprotan;
use App\Models\StokSaprotan;
use App\Services\SaprotanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class SaprotanController extends Controller
{
    public function __construct(
        protected SaprotanService $saprotanService
    ) {}

    /**
     * Daftar stok saprotan dan riwayat pembelian milik petani.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->status !== 'Aktif' || $user->role !== 'Anggota') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $stokQuery = StokSaprotan::where('id_pengguna', $user->id_pengguna)
            ->orderBy('kategori')
            ->orderBy('nama_barang');

        if ($kategori = $request->query('kategori')) {
            $stokQuery->where('kategori', strtolower($kategori));
        }

        $stokList = $stokQuery->get()->map(fn (StokSaprotan $s) => [
            'id_saprotan' => $s->id_saprotan,
            'nama_barang' => $s->nama_barang,
            'kategori' => $s->kategori,
            'satuan' => $s->satuan,
            'stok_tersedia' => (float) $s->stok_tersedia,
            'harga_rata_per_unit' => (float) $s->harga_rata_per_unit,
            'nilai_stok_tersisa' => $s->nilai_stok_tersisa,
        ]);

        $riwayatPembelian = PembelianSaprotan::with('saprotan:id_saprotan,nama_barang,kategori,satuan')
            ->where('id_pengguna', $user->id_pengguna)
            ->orderByDesc('tanggal_beli')
            ->orderByDesc('created_at')
            ->limit(30)
            ->get()
            ->map(fn (PembelianSaprotan $p) => [
                'id_pembelian' => $p->id_pembelian,
                'id_saprotan' => $p->id_saprotan,
                'nama_barang' => $p->saprotan?->nama_barang ?? '-',
                'kategori' => $p->saprotan?->kategori ?? 'lainnya',
                'satuan' => $p->saprotan?->satuan ?? 'kg',
                'jumlah' => (float) $p->jumlah,
                'total_harga' => (float) $p->total_harga,
                'harga_per_unit' => (float) $p->harga_per_unit,
                'tanggal_beli' => $p->tanggal_beli?->toDateString(),
                'toko_pemasok' => $p->toko_pemasok,
                'catatan' => $p->catatan,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Data stok saprotan berhasil diambil.',
            'data' => [
                'stok' => $stokList,
                'riwayat_pembelian' => $riwayatPembelian,
                'total_nilai_stok' => round($stokList->sum('nilai_stok_tersisa'), 2),
            ],
        ]);
    }

    /**
     * Catat pembelian baru (stok masuk).
     */
    public function storePembelian(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->status !== 'Aktif' || $user->role !== 'Anggota') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'id_saprotan' => 'nullable|string|exists:stok_saprotan,id_saprotan',
            'nama_barang' => 'required_without:id_saprotan|nullable|string|max:150',
            'kategori' => 'nullable|in:pupuk,bibit,obat,lainnya',
            'satuan' => 'nullable|string|max:30',
            'jumlah' => 'required|numeric|min:0.01',
            'total_harga' => 'required|numeric|min:0',
            'tanggal_beli' => 'nullable|date',
            'toko_pemasok' => 'nullable|string|max:150',
            'catatan' => 'nullable|string',
        ]);

        try {
            $pembelian = $this->saprotanService->catatPembelian($user, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Pembelian saprotan berhasil dicatat dan stok diperbarui.',
                'data' => $pembelian,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
