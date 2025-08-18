<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GeneralReceiptVouchersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $receipts;

    public function __construct($receipts)
    {
        $this->receipts = $receipts;
    }

    public function collection()
    {
        return $this->receipts;
    }

    public function headings(): array
    {
        return [
            'رقم السند',
            'تاريخ السند',
            'المبلغ',
            'طريقة الدفع',
            'الوصف',
        ];
    }

    public function map($receipt): array
    {
        return [
            $receipt->receipt_number,
            $receipt->receipt_date ? $receipt->receipt_date->format('Y-m-d') : '',
            number_format($receipt->amount, 2),
            $receipt->payment_method,
            $receipt->description,
        ];
    }
}
