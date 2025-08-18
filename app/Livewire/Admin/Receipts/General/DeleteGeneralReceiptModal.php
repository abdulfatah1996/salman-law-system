<?php

namespace App\Livewire\Admin\Receipts\General;

use App\Models\GeneralReceiptVoucher;
use Livewire\Component;

class DeleteGeneralReceiptModal extends Component
{
    public $show = false;
    public $receiptId;
    public $receipt_number;
    public $amount;

    public function openModal($id)
    {
        $receipt = GeneralReceiptVoucher::findOrFail($id);
        $this->receiptId = $id;
        $this->receipt_number = $receipt->receipt_number;
        $this->amount = $receipt->amount;
        $this->show = true;
    }

    public function closeModal()
    {
        $this->reset(['show', 'receiptId', 'receipt_number', 'amount']);
    }

    public function delete()
    {
        $receipt = GeneralReceiptVoucher::find($this->receiptId);
        if ($receipt) {
            $receipt->delete();
            $this->dispatch('general-receipt-voucher-deleted');
            $this->dispatch('toast', 'تم حذف السند بنجاح', 'success');
        }
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.general.delete-general-receipt-modal');
    }
}
