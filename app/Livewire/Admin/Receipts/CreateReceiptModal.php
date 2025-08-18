<?php

namespace App\Livewire\Admin\Receipts;

use App\Models\LegalCase;
use App\Models\ReceiptVoucher;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateReceiptModal extends Component
{
    public $show = false;

    public $receipt_number;
    public $receipt_date;
    public $legal_case_id;
    public $amount;
    public $payment_method = 'نقدًا';
    public $description;
    public $bank_name;
    public $cheque_number;

    protected $rules = [
        'receipt_number'   => 'nullable|string|max:50',
        'receipt_date'     => 'required|date',
        'legal_case_id'    => 'nullable|exists:legal_cases,id',
        'amount'           => 'required|numeric|min:0.01',
        'payment_method'   => 'required|string|max:50',
        'description'      => 'nullable|string|max:255',
        'bank_name'        => 'nullable|string|max:100',
        'cheque_number'    => 'nullable|string|max:100',
    ];

    protected $messages = [
        'receipt_date.required' => 'تاريخ السند مطلوب.',
        'amount.required' => 'المبلغ مطلوب.',
        'amount.min' => 'المبلغ يجب أن يكون أكبر من 0.',
        'payment_method.required' => 'طريقة الدفع مطلوبة.',
        'legal_case_id.exists' => 'القضية المحددة غير موجودة.',
        'receipt_number.max' => 'رقم السند يجب أن لا يتجاوز 50 حرفًا.',
        'description.max' => 'الوصف يجب أن لا يتجاوز 255 حرفًا.',
        'bank_name.max' => 'اسم البنك يجب أن لا يتجاوز 100 حرفًا.',
        'cheque_number.max' => 'رقم الشيك يجب أن لا يتجاوز 100 حرفًا.',
    ];

    public function openModal()
    {
        $this->resetValidation();
        $this->resetExcept('show');

        $lastId = ReceiptVoucher::max('id') + 1;
        $this->receipt_number = 'س.ق-' . str_pad($lastId, 4, '0', STR_PAD_LEFT); // مثال: سند-0007
        $this->receipt_date = now()->format('Y-m-d'); // تعيين التاريخ الحالي
        $this->legal_case_id = null;
        $this->amount = 0;
        $this->payment_method = 'نقدًا';
        $this->description = '';
        $this->bank_name = null;
        $this->cheque_number = null;

        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function updatedPaymentMethod($value)
    {
        if ($value !== 'شيك') {
            $this->cheque_number = null;
        }

        if (!in_array($value, ['شيك', 'تحويل بنكي'])) {
            $this->bank_name = null;
        }
    }

    public function save()
    {
        $this->validate();

        ReceiptVoucher::create([
            'receipt_number' => $this->receipt_number,
            'receipt_date' => $this->receipt_date,
            'legal_case_id' => $this->legal_case_id,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'description' => $this->description,
            'bank_name' => $this->bank_name,
            'cheque_number' => $this->cheque_number,
            'created_by' => Auth::id(),
        ]);

        $this->dispatch('voucherAdded');
        $this->closeModal();
        $this->dispatch('toast', 'تم إضافة سند القبض بنجاح.', 'success');
    }

    public function render()
    {
        $cases = LegalCase::latest()->pluck('case_name', 'id');
        return view('livewire.admin.receipts.create-receipt-modal', compact('cases'));
    }
}
