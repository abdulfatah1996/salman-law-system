<?php

namespace App\Livewire\Admin\Invoices;

use Livewire\Component;
use App\Models\Invoice;

class InvoiceShow extends Component
{
    public int $invoiceId;
    public ?Invoice $invoice = null;

    public function mount($invoiceId)
    {
        $this->invoiceId = $invoiceId;
        $this->loadInvoice();
    }

    public function loadInvoice()
    {
        $this->invoice = Invoice::with('items')->find($this->invoiceId);

        if (!$this->invoice) {
            abort(404, 'الفاتورة غير موجودة');
        }
    }

    public function render()
    {
        return view('livewire.admin.invoices.invoice-show');
    }
}
