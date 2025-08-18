<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DebtsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    public function __construct(public Collection $rows, public string $title = 'تقرير المديونيات') {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'اسم العميل',
            'الهاتف',
            'إجمالي الفواتير',
            'إجمالي سندات القبض',
            'إجمالي سندات الصرف',
            'الرصيد النهائي',
        ];
    }

    public function map($row): array
    {
        return [
            $row['client_name'],
            $row['client_phone'],
            number_format($row['total_invoices'], 2),
            number_format($row['total_receipt_vouchers'], 2),
            number_format($row['total_payment_vouchers'], 2),
            number_format($row['final_balance'], 2),
        ];
    }

    public function title(): string
    {
        return $this->title;
    }
}
