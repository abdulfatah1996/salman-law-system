<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReceiptVouchersExport implements FromCollection, WithHeadings, WithMapping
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

    // تعيين رؤوس الأعمدة في ملف الإكسل
    public function headings(): array
    {
        return [
            'رقم السند',
            'تاريخ السند',
            'رقم القضية',
            'اسم القضية',
            'المبلغ',
            'طريقة الدفع',
            'الوصف',
            'المُنشئ',
        ];
    }

    // تحديد كيفية رسم كل صف في ملف الإكسل
    public function map($receipt): array
    {
        return [
            $receipt->receipt_number,
            $receipt->receipt_date ? $receipt->receipt_date->format('Y-m-d') : '',
            $receipt->legalCase->case_number ?? '',
            $receipt->legalCase->case_name ?? '',
            number_format($receipt->amount, 2),
            $receipt->payment_method,
            $receipt->description,
            $receipt->creator->name ?? '',
        ];
    }
}
