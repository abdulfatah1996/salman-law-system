<?php

namespace App\Livewire\Admin\Invoices;

use Livewire\Component;
use App\Models\Invoice;

class InvoicePaymentModal extends Component
{
    public $invoice;
    public $show = false;

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function confirmPayment()
    {
        $this->invoice->update(['status' => 'مدفوعة']);
        $this->dispatch('toast', 'تم تأكيد الدفع بنجاح', 'success');
        $this->dispatch('invoicePaymentUpdated'); // Emit event to refresh the invoice table
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.invoices.invoice-payment-modal');
    }
}
