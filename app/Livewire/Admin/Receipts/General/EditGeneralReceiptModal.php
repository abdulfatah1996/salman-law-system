<?php

namespace App\Livewire\Admin\Receipts\General;

use App\Models\GeneralReceiptVoucher;
use Livewire\Component;

class EditGeneralReceiptModal extends Component
{
    public $voucherId;
    public $show = false;

    public $receipt_number;
    public $receipt_date;
    public $amount;
    public $payment_method;
    public $description;
    public $bank_name;
    public $cheque_number;
    public $from;

    protected $rules = [
        'receipt_date'     => 'required|date',
        'from'             => 'required|string|max:255',
        'amount'           => 'required|numeric|min:0.01',
        'payment_method'   => 'required|string|max:50',
        'description'      => 'nullable|string|max:255',
        'bank_name'        => 'nullable|string|max:100',
        'cheque_number'    => 'nullable|string|max:100',
    ];

    public function mount($voucherId)
    {
        $this->voucherId = $voucherId;
        $this->loadVoucher();
    }

    public function loadVoucher()
    {
        $voucher = GeneralReceiptVoucher::findOrFail($this->voucherId);

        $this->receipt_number = $voucher->receipt_number;
        $this->receipt_date   = $voucher->receipt_date->format('Y-m-d');
        $this->from           = $voucher->received_from;
        $this->amount         = $voucher->amount;
        $this->payment_method = $voucher->payment_method;
        $this->description    = $voucher->description;
        $this->bank_name      = $voucher->bank_name;
        $this->cheque_number  = $voucher->cheque_number;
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

        $voucher = GeneralReceiptVoucher::findOrFail($this->voucherId);
        $voucher->update([
            'receipt_date'   => $this->receipt_date,
            'received_from'  => $this->from,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method,
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
        ]);

        $this->dispatch('toast', 'تم تعديل السند بنجاح', 'success');
        $this->closeModal();
        $this->dispatch('general-receipt-voucher-updated');
    }

    public function render()
    {
        return view('livewire.admin.receipts.general.edit-general-receipt-modal');
    }
}
