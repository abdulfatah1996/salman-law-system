<?php

namespace App\Livewire\Admin\Receipts;

use App\Models\ReceiptVoucher;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LegalCase;

class ReceiptVoucherTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'voucherAdded' => '$refresh',
        'voucherUpdated' => '$refresh',
        'voucherDeleted' => '$refresh'
    ];

    public $payment_method = '';
    public $receipt_date = '';
    public $legal_case_id = '';

    public function updated($field)
    {
        $this->resetPage();
    }

    public function render()
    {
        $vouchers = ReceiptVoucher::with('legalCase')
            ->when($this->payment_method, fn($q) => $q->where('payment_method', $this->payment_method))
            ->when($this->receipt_date, fn($q) => $q->whereDate('receipt_date', $this->receipt_date))
            ->when($this->legal_case_id, fn($q) => $q->where('legal_case_id', $this->legal_case_id))
            ->latest()
            ->paginate(10);

        $cases = LegalCase::select('id', 'case_name')->orderBy('case_name')->get();

        return view('livewire.admin.receipts.receipt-voucher-table', compact('vouchers', 'cases'));
    }
}
