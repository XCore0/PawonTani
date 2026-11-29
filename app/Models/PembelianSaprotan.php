<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PembelianSaprotan extends Model
{
    protected $table = 'pembelian_saprotan';
    protected $primaryKey = 'id_pembelian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pembelian',
        'id_saprotan',
        'id_pengguna',
        'jumlah',
        'total_harga',
        'harga_per_unit',
        'tanggal_beli',
        'toko_pemasok',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'harga_per_unit' => 'decimal:2',
            'tanggal_beli' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PembelianSaprotan $model): void {
            if (empty($model->id_pembelian)) {
                $model->id_pembelian = static::generateId();
            }
        });
    }

    public static function generateId(): string
    {
        $date = now()->format('Ymd');
        do {
            $id = "PBS-{$date}-" . strtoupper(Str::random(4));
        } while (self::where('id_pembelian', $id)->exists());

        return $id;
    }

    public function saprotan(): BelongsTo
    {
        return $this->belongsTo(StokSaprotan::class, 'id_saprotan', 'id_saprotan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
