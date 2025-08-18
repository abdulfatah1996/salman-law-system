<?php

namespace App\Livewire\Admin\Invoices;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceTable extends Component
{
    use WithPagination;

    public $search = '';

    protected $listeners = [
        'invoiceCreated' => '$refresh',
        'invoiceUpdated' => '$refresh',
        'invoiceDeleted' => '$refresh',
        'invoicePaymentUpdated' => '$refresh',
    ];

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $invoices = Invoice::query()
            ->where('invoice_number', 'like', '%' . $this->search . '%')
            ->orWhere('client_name', 'like', '%' . $this->search . '%')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.admin.invoices.invoice-table', compact('invoices'));
    }
}
