<?php

namespace App\Livewire\Admin\Receipts\Payment;

use App\Models\PaymentVoucher;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreatePaymentVoucherModal extends Component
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
        'payment_number'   => 'required|string|max:50|unique:payment_vouchers,payment_number', // تحقق من عدم تكرار رقم السند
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
    public function openModal()
    {
        $this->resetValidation();
        $this->resetExcept(['show']);

        $lastId = PaymentVoucher::max('id') + 1;
        // إعدادات الحقول الافتراضية


        $this->payment_date = now()->format('Y-m-d');
        $this->payment_method = 'نقدًا';
        $this->payment_number = 'س.ص-' . str_pad($lastId, 4, '0', STR_PAD_LEFT); // مثال: سند-0007
        $this->to = 'الشخص المستفيد';
        $this->amount = 0;
        $this->description = 'وصف السبب من صرف المبلغ';
        $this->bank_name = '';
        $this->cheque_number = '';
        $this->legal_case_id = null; // تعيين القضية إلى لا شيء

        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function save()
    {
        $this->validate();

        PaymentVoucher::create([
            'payment_number' => $this->payment_number,
            'payment_date'   => $this->payment_date,
            'to'             => $this->to,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method,
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
            'created_by'     => Auth::id(),
            'legal_case_id'  => $this->legal_case_id, // حفظ القضية القانونية
        ]);

        $this->dispatch('paymentVoucherAdded');
        $this->dispatch('toast', 'تم إضافة سند الصرف بنجاح', 'success');
        $this->closeModal();
    }

    public function render()
    {
        $legalCases = \App\Models\LegalCase::all(); // جلب جميع القضايا القانونية
        return view('livewire.admin.receipts.payment.create-payment-voucher-modal', compact('legalCases'));
    }
}
