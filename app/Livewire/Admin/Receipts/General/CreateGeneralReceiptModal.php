<?php

namespace App\Livewire\Admin\Receipts\General;

use App\Models\GeneralReceiptVoucher;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateGeneralReceiptModal extends Component
{
    public $show = false;

    public $receipt_number;
    public $receipt_date;
    public $from;
    public $amount;
    public $payment_method = 'cash'; // default English to match ENUM
    public $description;
    public $bank_name;
    public $cheque_number;

    protected $rules = [
        'receipt_date'    => 'required|date',
        'from'            => 'required|string|max:255',
        'amount'          => 'required|numeric|min:0.01',
        'payment_method'  => 'required|in:cash,cheque,bank_transfer',
        'description'     => 'nullable|string|max:255',
        'bank_name'       => 'nullable|string|max:100',
        'cheque_number'   => 'nullable|string|max:100',
    ];

    protected $messages = [
        'receipt_date.required'   => 'تاريخ السند مطلوب.',
        'from.required'           => 'الجهة المستلمة منها مطلوبة.',
        'amount.required'         => 'المبلغ مطلوب.',
        'amount.min'              => 'المبلغ يجب أن يكون أكبر من 0.',
        'payment_method.required' => 'طريقة الدفع مطلوبة.',
        'payment_method.in'       => 'طريقة الدفع غير صحيحة.',
        'bank_name.required_if'   => 'اسم البنك مطلوب عند اختيار الشيك أو التحويل.',
        'cheque_number.required_if' => 'رقم الشيك مطلوب عند اختيار الشيك.',
    ];

    public function updatedPaymentMethod()
    {
        // فلش الحقول البنكية عند تغيير الطريقة لتفادي بقايا قيم
        if ($this->payment_method === 'cash') {
            $this->bank_name = null;
            $this->cheque_number = null;
        }
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->resetExcept(['show']);

        $lastId = (int) GeneralReceiptVoucher::max('id') + 1;
        $this->receipt_number = 'س.ق.ع-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
        $this->receipt_date = now()->format('Y-m-d');
        $this->amount = 0;
        $this->payment_method = 'cash'; // English
        $this->from = 'الجهة المستلمة منها';
        $this->description = 'وصف السند';

        $this->show = true;
    }

    public function save()
    {
        // قواعد شرطية للحقول البنكية
        $this->rules['bank_name'] = 'required_if:payment_method,cheque,bank_transfer|nullable|string|max:100';
        $this->rules['cheque_number'] = 'required_if:payment_method,cheque|nullable|string|max:100';

        $this->validate();

        GeneralReceiptVoucher::create([
            'receipt_number' => $this->receipt_number,
            'receipt_date'   => $this->receipt_date,
            'received_from'  => $this->from,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method, // already English for ENUM
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
            'created_by'     => Auth::id(),
        ]);

        $this->dispatch('general-receipt-voucher-created');
        $this->dispatch('toast', 'تم إضافة سند القبض العام بنجاح', 'success');

        $this->closeModal();
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function render()
    {
        return view('livewire.admin.receipts.general.create-general-receipt-modal');
    }
}
