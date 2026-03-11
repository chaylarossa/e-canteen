<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_SIAPKAN = 'sedang_disiapkan';
    public const STATUS_SIAP = 'siap_diambil';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_EXPIRED = 'expired';

    public const PAYMENT_PENDING = 'pending';
    public const PAYMENT_PAID = 'paid';

    protected $fillable = [
        'order_code',
        'user_id',
        'stand_id',
        'pickup_session',
        'payment_method',
        'payment_status',
        'order_status',
        'total_price',
        'product_id',
        'nama_makanan',
        'qty',
        'harga',
        'total_harga',
        'pilihan_pesan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stand()
    {
        return $this->belongsTo(Stand::class);
    }

    public function product()
    {
        return $this->belongsTo(Menu::class, 'product_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
