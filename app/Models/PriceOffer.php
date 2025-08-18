<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_number',
        'offer_date',
        'client_name',
        'phone',
        'status',
        'total_value',
        'discount_value',
        'net_value',
        'notes',
    ];

    // علاقة مع تفاصيل عرض السعر (سنضيفها بعد قليل)
    public function items()
    {
        return $this->hasMany(PriceOfferItem::class);
    }
}
