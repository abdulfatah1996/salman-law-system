<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentVoucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_number',
        'payment_date',
        'legal_case_id',
        'to',
        'amount',
        'payment_method',
        'description',
        'cheque_number',
        'bank_name',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'payment_method' => 'string', // نحتفظ بهذا كـ string (enum في db)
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
    // علاقة مع نموذج LegalCase
    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'legal_case_id');
    }

    // علاقة مع المستخدم الذي أنشأ السند
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
