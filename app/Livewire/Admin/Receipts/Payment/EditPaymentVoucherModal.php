<?php

namespace App\Livewire\Admin\Receipts\Payment;

use Livewire\Component;
use App\Models\PaymentVoucher;

class EditPaymentVoucherModal extends Component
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
    public $legal_case_id;

    protected $rules = [
        'payment_date'     => 'required|date',
        'to'               => 'required|string|max:255',
        'amount'           => 'required|numeric|min:0.01',
        'payment_method'   => 'required|string|max:50',
        'description'      => 'nullable|string|max:255',
        'bank_name'        => 'nullable|string|max:100',
        'cheque_number'    => 'nullable|string|max:100',
        'legal_case_id'    => 'nullable|exists:legal_cases,id', // تحقق من وجود القضية
    ];

    protected $messages = [
        'payment_date.required' => 'تاريخ السند مطلوب.',
        'to.required'           => 'اسم المستفيد مطلوب.',
        'amount.required'       => 'المبلغ مطلوب.',
        'amount.min'            => 'المبلغ يجب أن يكون أكبر من 0.',
        'payment_method.required' => 'طريقة الدفع مطلوبة.',
        'description.max'       => 'الوصف يجب أن لا يتجاوز 255 حرفًا.',
        'bank_name.max'         => 'اسم البنك يجب أن لا يتجاوز 100 حرفًا.',
        'cheque_number.max'     => 'رقم الشيك يجب أن لا يتجاوز 100 حرفًا.',
        'legal_case_id.exists'  => 'القضية المحددة غير موجودة.',
        'payment_number.required' => 'رقم السند مطلوب.',
        'payment_number.unique' => 'رقم السند موجود بالفعل.',
    ];

    public function mount($voucherId)
    {
        $voucher = PaymentVoucher::findOrFail($voucherId);

        $this->voucherId = $voucher->id;
        $this->payment_number = $voucher->payment_number;
        $this->payment_date = $voucher->payment_date->format('Y-m-d');
        $this->to = $voucher->to;
        $this->amount = $voucher->amount;
        $this->payment_method = $voucher->payment_method;
        $this->description = $voucher->description;
        $this->bank_name = $voucher->bank_name;
        $this->cheque_number = $voucher->cheque_number;
        $this->legal_case_id = $voucher->legal_case_id;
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

        $voucher = PaymentVoucher::findOrFail($this->voucherId);

        $voucher->update([
            'payment_date'   => $this->payment_date,
            'to'             => $this->to,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method,
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
            'legal_case_id'  => $this->legal_case_id,
        ]);

        $this->dispatch('paymentVoucherUpdated');
        $this->dispatch('toast', 'تم تعديل السند بنجاح', 'success');

        $this->closeModal();
    }

    public function render()
    {
        $legalCases = \App\Models\LegalCase::all(); // جلب جميع القضايا القانونية
        return view('livewire.admin.receipts.payment.edit-payment-voucher-modal', compact('legalCases'));
    }
}
