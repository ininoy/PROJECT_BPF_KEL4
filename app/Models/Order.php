<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_harga',
        'metode_pembayaran',
        'status_pembayaran',
        'alamat_pengiriman',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->status_pembayaran)) {
                $order->status_pembayaran = 'Belum Dibayar';
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}