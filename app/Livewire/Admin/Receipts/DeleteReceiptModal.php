<?php

namespace App\Livewire\Admin\Receipts;

use App\Models\ReceiptVoucher;
use Livewire\Component;

class DeleteReceiptModal extends Component
{
    public $show = false;
    public $receiptId;
    public $receipt_number;
    public $amount;

    protected $listeners = ['receiptDeleted' => 'render'];

    public function openModal($id)
    {
        $receipt = ReceiptVoucher::findOrFail($id);

        $this->receiptId = $receipt->id;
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
        ReceiptVoucher::findOrFail($this->receiptId)->delete();
        $this->dispatch('voucherDeleted'); // لتحديث الجدول مثلاً
        $this->dispatch('toast', 'تم حذف سند القبض بنجاح', 'success');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.delete-receipt-modal');
    }
}
