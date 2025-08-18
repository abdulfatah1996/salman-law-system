<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'legal_case_id',
        'session_date',
        'session_time',
        'location',
        'notes',
        'status',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'legal_case_id');
    }

    public function case()
    {
        return $this->belongsTo(LegalCase::class, 'legal_case_id');
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'scheduled' => 'مجدولة',
            'done'      => 'تمت',
            'canceled'  => 'ملغاة',
            default     => 'غير معروفة',
        };
    }

    public static function statusOptions(): array
    {
        return [
            'scheduled' => 'مجدولة',
            'done'      => 'تمت',
            'canceled'  => 'ملغاة',
        ];
    }
    public function getFormattedDateAttribute()
    {
        return $this->session_date?->translatedFormat('d F Y') ?? '';
    }

    public function getFormattedTimeAttribute()
    {
        if (!$this->session_time) return '';

        $formatted = date('h:i A', strtotime($this->session_time));

        // تحويل AM / PM إلى عربي
        $formatted = str_replace(['AM', 'PM'], ['صباحًا', 'مساءً'], $formatted);

        // تحويل الأرقام إلى عربية
        return $this->convertToArabicNumbers($formatted);
    }

    /**
     * تحويل الأرقام الإنجليزية إلى عربية
     */
    private function convertToArabicNumbers($string)
    {
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $arabic  = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        return str_replace($western, $arabic, $string);
    }

    // ✅ جلسة منتهية
    public function isPast(): bool
    {
        $date = $this->session_date instanceof \DateTime
            ? $this->session_date->format('Y-m-d')
            : $this->session_date;

        $datetime = new \DateTime($date . ' ' . $this->session_time);
        return $datetime < new \DateTime();
    }

    // ✅ جلسة قادمة
    public function isUpcoming(): bool
    {
        $date = $this->session_date instanceof \DateTime
            ? $this->session_date->format('Y-m-d')
            : $this->session_date;

        $datetime = new \DateTime($date . ' ' . $this->session_time);
        return $datetime > new \DateTime();
    }
}
