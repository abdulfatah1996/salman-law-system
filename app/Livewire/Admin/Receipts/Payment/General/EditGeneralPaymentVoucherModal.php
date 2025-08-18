<?php

namespace App\Livewire\Admin\Receipts\Payment\General;

use Livewire\Component;
use App\Models\GeneralPaymentVoucher;

class EditGeneralPaymentVoucherModal extends Component
{
    public $show = false;
    public $voucherId;
    public $payment_number;
    public $payment_date;
    public $to;
    public $amount;
    public $payment_method;
    public $description;
    public $bank_name;
    public $cheque_number;

    protected $rules = [
        'payment_date'     => 'required|date',
        'to'               => 'required|string|max:255',
        'amount'           => 'required|numeric|min:0.01',
        'payment_method'   => 'required|string|max:50',
        'description'      => 'nullable|string|max:255',
        'bank_name'        => 'nullable|string|max:100',
        'cheque_number'    => 'nullable|string|max:100',
    ];

    protected $messages = [
        'payment_date.required'     => 'تاريخ السند مطلوب.',
        'to.required'               => 'اسم المستفيد مطلوب.',
        'amount.required'           => 'المبلغ مطلوب.',
        'amount.min'                => 'المبلغ يجب أن يكون أكبر من 0.',
        'payment_method.required'   => 'طريقة الدفع مطلوبة.',
    ];

    public function mount($voucherId)
    {
        $voucher = GeneralPaymentVoucher::findOrFail($voucherId);

        $this->voucherId = $voucher->id;
        $this->payment_number = $voucher->payment_number;
        $this->payment_date = $voucher->payment_date->format('Y-m-d');
        $this->to = $voucher->to;
        $this->amount = $voucher->amount;
        $this->payment_method = $voucher->payment_method;
        $this->description = $voucher->description;
        $this->bank_name = $voucher->bank_name;
        $this->cheque_number = $voucher->cheque_number;
    }

    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function update()
    {
        $this->validate();

        GeneralPaymentVoucher::findOrFail($this->voucherId)->update([
            'payment_date'   => $this->payment_date,
            'to'             => $this->to,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method,
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
        ]);

        $this->dispatch('generalPaymentVoucherUpdated');
        $this->dispatch('toast', 'تم تعديل سند الصرف العام بنجاح', 'success');

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.payment.general.edit-general-payment-voucher-modal');
    }
}
