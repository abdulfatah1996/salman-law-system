<?php

namespace App\Livewire\Admin\Receipts\Payment\General;

use App\Models\GeneralPaymentVoucher;
use Livewire\Component;
use Livewire\WithPagination;


class GeneralPaymentVoucherTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';

    protected $listeners = [
        'generalPaymentVoucherDeleted' => '$refresh',
        'generalPaymentVoucherUpdated' => '$refresh',
        'generalPaymentVoucherAdded'   => '$refresh',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $vouchers = GeneralPaymentVoucher::latest()
            ->where(function ($query) {
                $query->where('payment_number', 'like', "%{$this->search}%")
                      ->orWhere('to', 'like', "%{$this->search}%");
            })
            ->paginate(10);

        return view('livewire.admin.receipts.payment.general.general-payment-voucher-table', [
            'vouchers' => $vouchers,
        ]);
    }
}
