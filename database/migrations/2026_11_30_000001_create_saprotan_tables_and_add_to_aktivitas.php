<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_saprotan', function (Blueprint $table) {
            $table->string('id_saprotan', 30)->primary();
            $table->string('id_pengguna', 30)->index();
            $table->string('id_kelompok', 30)->nullable()->index();
            $table->string('nama_barang', 150);
            $table->string('kategori', 30)->default('pupuk'); // pupuk, bibit, obat, lainnya
            $table->string('satuan', 30)->default('kg');
            $table->decimal('stok_tersedia', 12, 2)->default(0);
            $table->decimal('harga_rata_per_unit', 14, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->cascadeOnDelete();
        });

        Schema::create('pembelian_saprotan', function (Blueprint $table) {
            $table->string('id_pembelian', 30)->primary();
            $table->string('id_saprotan', 30)->index();
            $table->string('id_pengguna', 30)->index();
            $table->decimal('jumlah', 12, 2);
            $table->decimal('total_harga', 14, 2);
            $table->decimal('harga_per_unit', 14, 2);
            $table->date('tanggal_beli');
            $table->string('toko_pemasok', 150)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_saprotan')
                ->references('id_saprotan')
                ->on('stok_saprotan')
                ->cascadeOnDelete();

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->cascadeOnDelete();
        });

        Schema::table('aktivitas_tanam', function (Blueprint $table) {
            $table->string('id_saprotan', 30)->nullable()->after('id_siklus')->index();
            $table->decimal('jumlah_pakai', 12, 2)->nullable()->after('id_saprotan');

            $table->foreign('id_saprotan')
                ->references('id_saprotan')
                ->on('stok_saprotan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('aktivitas_tanam', function (Blueprint $table) {
            $table->dropForeign(['id_saprotan']);
            $table->dropColumn(['id_saprotan', 'jumlah_pakai']);
        });

        Schema::dropIfExists('pembelian_saprotan');
        Schema::dropIfExists('stok_saprotan');
    }
};
