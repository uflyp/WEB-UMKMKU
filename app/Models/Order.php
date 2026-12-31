<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_pesanan',
    'product_id',
    'nama_produk',
    'nama_toko',
    'nama_pembeli',
    'no_wa',
    'alamat',
    'jumlah',
    'harga_satuan',
    'total',
    'metode_pembayaran',
    'catatan',
    'status',
])]
class Order extends Model
{
    public const STATUS_OPTIONS = [
        'menunggu' => 'Menunggu Konfirmasi',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'batal' => 'Dibatalkan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
            'total' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_OPTIONS[$this->status] ?? ucfirst($this->status);
    }

    public function getTotalFormatAttribute(): string
    {
        return 'Rp'.number_format($this->total, 0, ',', '.');
    }
}
