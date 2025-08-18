<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralReceiptVoucher extends Model
{
    /** @use HasFactory<\Database\Factories\GeneralReceiptVoucherFactory> */
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'receipt_date',
        'received_from',
        'amount',
        'payment_method',
        'description',
        'cheque_number',
        'bank_name',
        'created_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
