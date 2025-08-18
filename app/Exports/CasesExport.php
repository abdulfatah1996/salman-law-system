<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class CasesExport implements FromCollection, WithHeadings, WithTitle
{
    protected $cases;
    protected $sheetTitle;

    public function __construct(Collection $cases, $sheetTitle = 'تقرير القضايا')
    {
        $this->cases = $cases;
        $this->sheetTitle = $sheetTitle;
    }

    public function collection()
    {
        return $this->cases->map(function ($case) {
            return [
                'رقم القضية' => $case->case_number,
                'اسم القضية' => $case->case_name,
                'المحكمة' => $case->court_name,
                'الحالة' => $case->case_status_label,
                'تاريخ التسجيل' => $case->created_at->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'رقم القضية',
            'اسم القضية',
            'المحكمة',
            'الحالة',
            'تاريخ التسجيل',
        ];
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }
}
