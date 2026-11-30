<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->string('id_panen', 30)->nullable()->after('id_komoditas')->index();

            $table->foreign('id_panen')
                ->references('id_panen')
                ->on('panen')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['id_panen']);
            $table->dropColumn('id_panen');
        });
    }
};
