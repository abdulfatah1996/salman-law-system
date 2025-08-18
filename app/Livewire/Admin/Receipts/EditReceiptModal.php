<?php

namespace App\Livewire\Admin\Receipts;

use App\Models\LegalCase;
use App\Models\ReceiptVoucher;
use Livewire\Component;

class EditReceiptModal extends Component
{
    public $receipt;
    public $show = false;

    public $receipt_number;
    public $receipt_date;
    public $legal_case_id;
    public $amount;
    public $payment_method;
    public $description;
    public $bank_name;
    public $cheque_number;

    protected $rules = [
        'receipt_date'     => 'required|date',
        'legal_case_id'    => 'nullable|exists:legal_cases,id',
        'amount'           => 'required|numeric|min:0.01',
        'payment_method'   => 'required|string|max:50',
        'description'      => 'nullable|string|max:255',
        'bank_name'        => 'nullable|string|max:100',
        'cheque_number'    => 'nullable|string|max:100',
    ];

    public function mount(ReceiptVoucher $receipt)
    {
        $this->receipt = $receipt;
        $this->fill([
            'receipt_number'  => $receipt->receipt_number,
            'receipt_date'    => $receipt->receipt_date->format('Y-m-d'),
            'legal_case_id'   => $receipt->legal_case_id,
            'amount'          => $receipt->amount,
            'payment_method'  => $receipt->payment_method,
            'description'     => $receipt->description,
            'bank_name'       => $receipt->bank_name,
            'cheque_number'   => $receipt->cheque_number,
        ]);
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

    public function openModal()
    {
        $this->resetValidation();
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function update()
    {
        $this->validate();

        $this->receipt->update([
            'receipt_date' => $this->receipt_date,
            'legal_case_id' => $this->legal_case_id,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'description' => $this->description,
            'bank_name' => $this->bank_name,
            'cheque_number' => $this->cheque_number,
        ]);

        $this->dispatch('voucherUpdated');
        $this->closeModal();
        $this->dispatch('toast', 'تم تعديل سند القبض بنجاح.', 'success');
    }

    public function render()
    {
        $cases = LegalCase::latest()->pluck('case_name', 'id');
        return view('livewire.admin.receipts.edit-receipt-modal', compact('cases'));
    }
}
