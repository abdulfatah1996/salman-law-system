<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentVouchersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $payments;

    public function __construct($payments)
    {
        $this->payments = $payments;
    }

    public function collection()
    {
        return $this->payments;
    }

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
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->payment_number,
            $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '',
            $payment->legalCase->case_number ?? '',
            $payment->legalCase->case_name ?? '',
            number_format($payment->amount, 2),
            $payment->payment_method,
            $payment->description,
        ];
    }
}
