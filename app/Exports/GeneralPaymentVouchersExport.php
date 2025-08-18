<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GeneralPaymentVouchersExport implements FromCollection, WithHeadings, WithMapping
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
            'الجهة المستفيدة',
            'المبلغ',
            'طريقة الدفع',
            'اسم البنك',
            'رقم الشيك',
            'الوصف',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->payment_number,
            $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '',
            $payment->to,
            number_format($payment->amount, 2),
            $payment->payment_method,
            $payment->bank_name,
            $payment->cheque_number,
            $payment->description,
        ];
    }
}
