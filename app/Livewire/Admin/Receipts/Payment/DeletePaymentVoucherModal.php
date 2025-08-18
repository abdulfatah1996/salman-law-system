<?php

namespace App\Livewire\Admin\Receipts\Payment;

use Livewire\Component;
use App\Models\PaymentVoucher;

class DeletePaymentVoucherModal extends Component
{
    public $show = false;
    public $voucherId;
    public $payment_number;
    public $amount;

    public function mount($voucherId)
    {
        $voucher = PaymentVoucher::findOrFail($voucherId);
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
        PaymentVoucher::findOrFail($this->voucherId)->delete();

        $this->dispatch('paymentVoucherDeleted');
        $this->dispatch('toast', 'تم حذف السند بنجاح', 'success');

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.receipts.payment.delete-payment-voucher-modal');
    }
}
