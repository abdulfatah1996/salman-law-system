<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralPaymentVoucher extends Model
{
    protected $fillable = [
        'payment_number',
        'payment_date',
        'to',
        'amount',
        'payment_method',
        'bank_name',
        'cheque_number',
        'description',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'payment_method' => 'string',
    ];
    public const PAYMENT_METHODS = [
        'cash' => 'نقدًا',
        'cheque' => 'شيك',
        'bank_transfer' => 'تحويل بنكي',
    ];

    public function getPaymentMethodLabelAttribute()
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }
}
