<?php

namespace App\Services;

use App\Models\PembelianSaprotan;
use App\Models\Pengguna;
use App\Models\StokSaprotan;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaprotanService
{
    /**
     * Catat pembelian saprotan (stok masuk) dan perbarui harga rata-rata tertimbang.
     */
    public function catatPembelian(Pengguna $user, array $data): PembelianSaprotan
    {
        $jumlah = (float) ($data['jumlah'] ?? 0);
        $totalHarga = (float) ($data['total_harga'] ?? 0);

        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah pembelian harus lebih dari 0.');
        }
        if ($totalHarga < 0) {
            throw new InvalidArgumentException('Total harga tidak boleh negatif.');
        }

        $hargaPerUnit = round($totalHarga / $jumlah, 2);

        return DB::transaction(function () use ($user, $data, $jumlah, $totalHarga, $hargaPerUnit) {
            if (!empty($data['id_saprotan'])) {
                $stok = StokSaprotan::where('id_saprotan', $data['id_saprotan'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($stok->id_pengguna !== $user->id_pengguna) {
                    throw new AuthorizationException('Anda tidak memiliki akses ke stok saprotan ini.');
                }
            } else {
                $nama = trim((string) ($data['nama_barang'] ?? ''));
                $kategori = strtolower(trim((string) ($data['kategori'] ?? 'pupuk')));
                $satuan = strtolower(trim((string) ($data['satuan'] ?? 'kg')));

                if ($nama === '') {
                    throw new InvalidArgumentException('Nama barang wajib diisi.');
                }

                // Cek apakah barang dengan nama & satuan sama sudah ada milik petani
                $existing = StokSaprotan::where('id_pengguna', $user->id_pengguna)
                    ->whereRaw('LOWER(nama_barang) = ?', [strtolower($nama)])
                    ->where('satuan', $satuan)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    $stok = $existing;
                } else {
                    $stok = new StokSaprotan([
                        'id_pengguna' => $user->id_pengguna,
                        'id_kelompok' => $user->id_kelompok,
                        'nama_barang' => $nama,
                        'kategori' => $kategori,
                        'satuan' => $satuan,
                        'stok_tersedia' => 0,
                        'harga_rata_per_unit' => 0,
                    ]);
                    $stok->save();
                }
            }

            $oldStok = max(0.0, (float) $stok->stok_tersedia);
            $oldAvg = max(0.0, (float) $stok->harga_rata_per_unit);
            $newStok = round($oldStok + $jumlah, 2);
            $newAvg = $newStok > 0
                ? round((($oldStok * $oldAvg) + $totalHarga) / $newStok, 2)
                : $hargaPerUnit;

            $stok->stok_tersedia = $newStok;
            $stok->harga_rata_per_unit = $newAvg;
            $stok->save();

            $pembelian = new PembelianSaprotan([
                'id_saprotan' => $stok->id_saprotan,
                'id_pengguna' => $user->id_pengguna,
                'jumlah' => $jumlah,
                'total_harga' => $totalHarga,
                'harga_per_unit' => $hargaPerUnit,
                'tanggal_beli' => $data['tanggal_beli'] ?? now()->toDateString(),
                'toko_pemasok' => $data['toko_pemasok'] ?? null,
                'catatan' => $data['catatan'] ?? null,
            ]);
            $pembelian->save();

            return $pembelian->load('saprotan');
        });
    }

    /**
     * Kurangi stok saprotan saat dipakai di aktivitas tanam, dan kembalikan nilai biaya terpakai.
     */
    public function pakaiStokUntukAktivitas(Pengguna $user, string $idSaprotan, float $jumlahPakai): float
    {
        if ($jumlahPakai <= 0) {
            throw new InvalidArgumentException('Jumlah pemakaian stok harus lebih dari 0.');
        }

        $stok = StokSaprotan::where('id_saprotan', $idSaprotan)
            ->lockForUpdate()
            ->firstOrFail();

        if ($stok->id_pengguna !== $user->id_pengguna) {
            throw new AuthorizationException('Anda tidak memiliki akses ke stok saprotan ini.');
        }

        if ((float) $stok->stok_tersedia < $jumlahPakai) {
            throw new InvalidArgumentException(
                "Stok {$stok->nama_barang} tidak mencukupi (tersedia: {$stok->stok_tersedia} {$stok->satuan})."
            );
        }

        $biayaTerpakai = round($jumlahPakai * (float) $stok->harga_rata_per_unit, 2);
        $stok->stok_tersedia = round((float) $stok->stok_tersedia - $jumlahPakai, 2);
        $stok->save();

        return $biayaTerpakai;
    }

    /**
     * Kembalikan stok saprotan jika aktivitas yang memakai stok diubah atau dihapus.
     */
    public function kembalikanStokDariAktivitas(string $idSaprotan, float $jumlahPakai): void
    {
        if ($jumlahPakai <= 0) {
            return;
        }

        $stok = StokSaprotan::where('id_saprotan', $idSaprotan)
            ->lockForUpdate()
            ->first();

        if ($stok) {
            $stok->stok_tersedia = round((float) $stok->stok_tersedia + $jumlahPakai, 2);
            $stok->save();
        }
    }
}
