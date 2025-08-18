<?php

namespace App\Livewire\Admin\Receipts\General;

use App\Models\GeneralReceiptVoucher;
use Livewire\Component;
use Livewire\WithPagination;

class GeneralReceiptVoucherTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    protected $listeners = [
        'general-receipt-voucher-created' => 'render',
        'general-receipt-voucher-updated' => 'render',
        'general-receipt-voucher-deleted' => 'render'
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $vouchers = GeneralReceiptVoucher::latest()
            ->where('receipt_number', 'like', "%{$this->search}%")
            ->orWhere('received_from', 'like', "%{$this->search}%")
            ->paginate($this->perPage);

        return view('livewire.admin.receipts.general.general-receipt-voucher-table', [
            'vouchers' => $vouchers
        ]);
    }
}
