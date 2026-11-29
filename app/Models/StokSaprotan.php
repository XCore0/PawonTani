<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class StokSaprotan extends Model
{
    use SoftDeletes;

    protected $table = 'stok_saprotan';
    protected $primaryKey = 'id_saprotan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_saprotan',
        'id_pengguna',
        'id_kelompok',
        'nama_barang',
        'kategori',
        'satuan',
        'stok_tersedia',
        'harga_rata_per_unit',
    ];

    protected function casts(): array
    {
        return [
            'stok_tersedia' => 'decimal:2',
            'harga_rata_per_unit' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (StokSaprotan $model): void {
            if (empty($model->id_saprotan)) {
                $model->id_saprotan = static::generateId();
            }
        });
    }

    public static function generateId(): string
    {
        $date = now()->format('Ymd');
        do {
            $id = "SPR-{$date}-" . strtoupper(Str::random(4));
        } while (self::withTrashed()->where('id_saprotan', $id)->exists());

        return $id;
    }

    public function getNilaiStokTersisaAttribute(): float
    {
        return round((float) $this->stok_tersedia * (float) $this->harga_rata_per_unit, 2);
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(PembelianSaprotan::class, 'id_saprotan', 'id_saprotan');
    }
}
