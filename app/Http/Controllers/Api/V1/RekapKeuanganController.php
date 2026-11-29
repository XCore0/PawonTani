<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AktivitasTanam;
use App\Models\Panen;
use App\Models\PembelianSaprotan;
use App\Models\StokSaprotan;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RekapKeuanganController extends Controller
{
    /**
     * Rekapitulasi pemasukan, pengeluaran terpakai, laba/rugi bersih, dan sisa stok saprotan petani.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->status !== 'Aktif' || $user->role !== 'Anggota') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $idLahan = $request->query('id_lahan');
        $idSiklus = $request->query('id_siklus');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        // 1. Pemasukan (Transaksi Penjualan valid milik petani)
        $penjualanQuery = TransaksiPenjualan::where('id_pengguna', $user->id_pengguna)
            ->where('status_pembayaran', '!=', 'dibatalkan');

        if ($idSiklus) {
            $panenIds = Panen::where('id_pengguna', $user->id_pengguna)
                ->where('id_siklus', $idSiklus)
                ->pluck('id_panen');
            $penjualanQuery->whereIn('id_panen', $panenIds);
        } elseif ($idLahan) {
            $panenIds = Panen::where('id_pengguna', $user->id_pengguna)
                ->where('id_lahan', $idLahan)
                ->pluck('id_panen');
            $penjualanQuery->whereIn('id_panen', $panenIds);
        }

        if ($tanggalMulai && $tanggalSelesai) {
            $penjualanQuery->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalSelesai]);
        }

        $totalPemasukan = round((float) (clone $penjualanQuery)->sum('total_harga'), 2);
        $totalKasMasuk = round((float) (clone $penjualanQuery)->sum('total_dibayar'), 2);
        $jumlahTransaksiPenjualan = (clone $penjualanQuery)->count();

        // 2. Pengeluaran Terpakai dari Aktivitas Tanam
        $aktivitasQuery = AktivitasTanam::with('saprotan:id_saprotan,kategori')
            ->where('id_pengguna', $user->id_pengguna);

        if ($idSiklus) {
            $aktivitasQuery->where('id_siklus', $idSiklus);
        } elseif ($idLahan) {
            $aktivitasQuery->where('id_lahan', $idLahan);
        }

        if ($tanggalMulai && $tanggalSelesai) {
            $aktivitasQuery->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
        }

        $aktivitasList = $aktivitasQuery->get();
        $rincian = [
            'pupuk' => 0.0,
            'bibit' => 0.0,
            'obat' => 0.0,
            'biaya_petik' => 0.0,
            'lainnya' => 0.0,
        ];

        foreach ($aktivitasList as $akt) {
            $biaya = (float) ($akt->biaya ?? 0);
            if ($biaya <= 0) {
                continue;
            }

            $katSaprotan = strtolower((string) ($akt->saprotan?->kategori ?? ''));
            $katAkt = strtolower((string) ($akt->kategori ?? ''));

            if ($katSaprotan === 'pupuk' || str_contains($katAkt, 'pupuk')) {
                $rincian['pupuk'] += $biaya;
            } elseif ($katSaprotan === 'bibit' || str_contains($katAkt, 'bibit') || str_contains($katAkt, 'tanam')) {
                $rincian['bibit'] += $biaya;
            } elseif ($katSaprotan === 'obat' || str_contains($katAkt, 'semprot') || str_contains($katAkt, 'obat')) {
                $rincian['obat'] += $biaya;
            } else {
                $rincian['lainnya'] += $biaya;
            }
        }

        // 3. Biaya Petik / Pemanenan dari Panen
        $panenQuery = Panen::where('id_pengguna', $user->id_pengguna);
        if ($idSiklus) {
            $panenQuery->where('id_siklus', $idSiklus);
        } elseif ($idLahan) {
            $panenQuery->where('id_lahan', $idLahan);
        }
        if ($tanggalMulai && $tanggalSelesai) {
            $panenQuery->whereBetween('tanggal_panen', [$tanggalMulai, $tanggalSelesai]);
        }

        $rincian['biaya_petik'] = round((float) $panenQuery->sum('biaya_panen'), 2);

        $rincian = array_map(fn ($v) => round($v, 2), $rincian);
        $totalPengeluaran = round(array_sum($rincian), 2);
        $labaRugiBersih = round($totalPemasukan - $totalPengeluaran, 2);

        // 4. Info Stok Saprotan Tersisa & Total Belanja Saprotan
        $belanjaQuery = PembelianSaprotan::where('id_pengguna', $user->id_pengguna);
        if ($tanggalMulai && $tanggalSelesai) {
            $belanjaQuery->whereBetween('tanggal_beli', [$tanggalMulai, $tanggalSelesai]);
        }
        $totalBelanjaSaprotan = round((float) $belanjaQuery->sum('total_harga'), 2);

        $stokList = StokSaprotan::where('id_pengguna', $user->id_pengguna)->get();
        $nilaiStokTersisa = round((float) $stokList->sum(fn (StokSaprotan $s) => $s->nilai_stok_tersisa), 2);

        return response()->json([
            'success' => true,
            'message' => 'Rekapitulasi keuangan berhasil diambil.',
            'data' => [
                'total_pemasukan' => $totalPemasukan,
                'total_kas_masuk' => $totalKasMasuk,
                'jumlah_transaksi_penjualan' => $jumlahTransaksiPenjualan,
                'total_pengeluaran' => $totalPengeluaran,
                'laba_rugi_bersih' => $labaRugiBersih,
                'rincian_pengeluaran' => $rincian,
                'total_belanja_saprotan' => $totalBelanjaSaprotan,
                'nilai_stok_tersisa' => $nilaiStokTersisa,
            ],
        ]);
    }
}
