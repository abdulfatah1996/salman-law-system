<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptVoucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'receipt_date',
        'legal_case_id',
        'amount',
        'payment_method',
        'description',
        'bank_name',
        'cheque_number',
        'attachment',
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

    // 🧾 العلاقة مع القضية
    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'legal_case_id');
    }

    // 👤 العلاقة مع المستخدم الذي أنشأ السند
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
