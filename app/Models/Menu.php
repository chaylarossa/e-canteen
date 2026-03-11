<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'stand_id',
        'category_id',
        'name',
        'price',
        'stock',
        'type',
        'photo',
        'description',
        'status',
        'variations',
    ];

    protected $casts = [
        'variations' => 'array',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return $this->photo ? asset('storage/' . ltrim($this->photo, '/')) : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stand()
    {
        return $this->belongsTo(Stand::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'product_id');
    }
}
