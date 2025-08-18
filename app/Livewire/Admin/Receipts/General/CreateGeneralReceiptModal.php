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
    public $payment_method = 'نقداً';
    public $description;
    public $bank_name;
    public $cheque_number;

    protected $rules = [
        'receipt_date'     => 'required|date',
        'from'             => 'required|string|max:255',
        'amount'           => 'required|numeric|min:0.01',
        'payment_method'   => 'required|string|max:50',
        'description'      => 'nullable|string|max:255',
        'bank_name'        => 'nullable|string|max:100',
        'cheque_number'    => 'nullable|string|max:100',
    ];

    protected $messages = [
        'receipt_date.required' => 'تاريخ السند مطلوب.',
        'from.required'         => 'الجهة المستلمة منها مطلوبة.',
        'amount.required'       => 'المبلغ مطلوب.',
        'amount.min'            => 'المبلغ يجب أن يكون أكبر من 0.',
        'payment_method.required' => 'طريقة الدفع مطلوبة.',
    ];

    public function openModal()
    {
        $this->resetValidation();
        $this->resetExcept(['show']);

        $lastId = GeneralReceiptVoucher::max('id') + 1;
        $this->receipt_number = 'س.ق.ع-' . str_pad($lastId, 4, '0', STR_PAD_LEFT); // مثال: سند-0007
        $this->receipt_date = now()->format('Y-m-d'); // تعيين التاريخ الحالي
        $this->amount = 0;
        $this->payment_method = 'نقداً';
        $this->from = 'الجهة المستلمة منها';
        $this->description = 'وصف السند';

        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function save()
    {
        $this->validate();

        GeneralReceiptVoucher::create([
            'receipt_number' => $this->receipt_number,
            'receipt_date'   => $this->receipt_date,
            'received_from'  => $this->from,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method,
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
            'created_by'     => Auth::id(),
        ]);

        // إرسال إشعارات Livewire
        $this->dispatch('general-receipt-voucher-created');
        $this->dispatch('toast', 'تم إضافة سند القبض العام بنجاح', 'success');

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.general.create-general-receipt-modal');
    }
}
