<?php

namespace App\Livewire\Admin\Receipts\Payment\General;

use App\Models\GeneralPaymentVoucher;
use Livewire\Component;

class DeleteGeneralPaymentVoucherModal extends Component
{
    public $show = false;
    public $voucherId;
    public $payment_number;
    public $amount;

    public function mount($voucherId)
    {
        $voucher = GeneralPaymentVoucher::findOrFail($voucherId);
        $this->voucherId = $voucher->id;
        $this->payment_number = $voucher->payment_number;
        $this->amount = $voucher->amount;
    }

    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function delete()
    {
        GeneralPaymentVoucher::findOrFail($this->voucherId)->delete();

        $this->dispatch('generalPaymentVoucherDeleted');
        $this->dispatch('toast', 'تم حذف سند الصرف العام بنجاح', 'success');

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.payment.general.delete-general-payment-voucher-modal');
    }
}
