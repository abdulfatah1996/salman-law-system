<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceOfferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'price_offer_id',
        'item_name',
        'description',
        'unit_price',
        'quantity',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    // 🔗 العلاقة مع عرض السعر
    public function priceOffer()
    {
        return $this->belongsTo(PriceOffer::class);
    }

    // 🧮 حساب المجموع الفرعي لهذا العنصر
    public function getTotalAttribute()
    {
        return $this->unit_price * $this->quantity;
    }
}
