<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    use HasFactory;

    protected $table = 'legal_cases';

    protected $fillable = [
        'case_date',
        'case_number',
        'case_name',
        'client_name',
        'client_phone',
        'client_address',
        'client_id_number',
        'court_name',
        'case_status',
        'first_session',
        'session_location',
        'session_time',
        'judicial_demand',
        'notes',
        'documents', // 🟩 تمت الإضافة هنا
        'archived',
    ];

    protected $casts = [
        'case_date' => 'date',
        'first_session' => 'date',
        'session_time' => 'datetime:H:i',
        'documents' => 'array', // 🟩 كاست تلقائي كمصفوفة
        'archived' => 'boolean',
    ];



    public function getCaseDateFormattedAttribute()
    {
        return $this->case_date ? $this->case_date->format('Y-m-d') : null;
    }
    // قضايا نشطة فقط
    public function scopeActive($query)
    {
        return $query->where('archived', false);
    }

    // قضايا مؤرشفة فقط
    public function scopeArchived($query)
    {
        return $query->where('archived', true);
    }
    public function isArchived()
    {
        return $this->archived === true;
    }
    public function getCaseStatusLabelAttribute()
    {
        return match ($this->case_status) {
            'open' => 'مفتوحة',
            'closed' => 'مغلقة',
            'suspended' => 'معلقة',
            default => 'غير معروفة',
        };
    }

    public static function caseStatusOptions(): array
    {
        return [
            'open' => 'مفتوحة',
            'closed' => 'مغلقة',
            'suspended' => 'معلقة',
        ];
    }


    protected static function booted()
    {
        static::creating(function ($case) {
            // منطق عند إنشاء قضية جديدة مثل تسجيل النشاط
        });

        static::updating(function ($case) {
            // منطق عند تعديل
        });
    }

    public function caseSessions()
    {
        return $this->hasMany(CaseSession::class, 'legal_case_id');
    }

    // علاقة الفواتير
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'legal_case_id');
    }

    // علاقة سندات الدفع (صرف)
    public function paymentVouchers()
    {
        return $this->hasMany(PaymentVoucher::class, 'legal_case_id');
    }

    // علاقة سندات القبض (المدفوعات)
    public function receiptVouchers()
    {
        return $this->hasMany(ReceiptVoucher::class, 'legal_case_id');
    }
}
