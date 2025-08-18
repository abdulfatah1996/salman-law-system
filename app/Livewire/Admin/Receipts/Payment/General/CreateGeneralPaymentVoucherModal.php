<?php

namespace App\Livewire\Admin\Receipts\Payment\General;

use App\Models\GeneralPaymentVoucher;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateGeneralPaymentVoucherModal extends Component
{
    public $show = false;

    public $payment_number;
    public $payment_date;
    public $to;
    public $amount;
    public $payment_method = 'نقدًا';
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
        'payment_date.required' => 'تاريخ السند مطلوب.',
        'to.required'           => 'اسم المستفيد مطلوب.',
        'amount.required'       => 'المبلغ مطلوب.',
        'amount.min'            => 'المبلغ يجب أن يكون أكبر من 0.',
        'payment_method.required' => 'طريقة الدفع مطلوبة.',
    ];

    public function openModal()
    {
        $this->resetValidation();
        $this->resetExcept(['show']);

        $lastId = GeneralPaymentVoucher::max('id') + 1;

        $this->payment_date = now()->format('Y-m-d');
        $this->payment_method = 'نقدًا';
        $this->payment_number = 'س.ص.ع-' . str_pad($lastId, 4, '0', STR_PAD_LEFT); // مثال: س.ص.ع-0007
        $this->to = 'الشخص المستفيد';
        $this->amount = 0;
        $this->description = 'وصف السبب من صرف المبلغ';
        $this->bank_name = '';
        $this->cheque_number = '';

        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function save()
    {
        $this->validate();

        GeneralPaymentVoucher::create([
            'payment_number' => $this->payment_number,
            'payment_date'   => $this->payment_date,
            'to'             => $this->to,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method,
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
        ]);

        $this->dispatch('generalPaymentVoucherAdded');
        $this->dispatch('toast', 'تم إضافة سند الصرف العام بنجاح', 'success');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.payment.general.create-general-payment-voucher-modal');
    }
}
