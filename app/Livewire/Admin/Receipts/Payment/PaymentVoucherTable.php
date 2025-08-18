<?php

namespace App\Livewire\Admin\Receipts\Payment;

use App\Models\PaymentVoucher;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentVoucherTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $payment_method = '';  // أضفنا متغير الفلتر

    protected $listeners = [
        'paymentVoucherAdded' => '$refresh',
        'paymentVoucherUpdated' => '$refresh',
        'paymentVoucherDeleted' => '$refresh'
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPaymentMethod()
    {
        $this->resetPage();
    }

    public function render()
    {
        $vouchers = PaymentVoucher::latest()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('payment_number', 'like', "%{$this->search}%")
                      ->orWhere('to', 'like', "%{$this->search}%");
                });
            })
            ->when($this->payment_method, function ($query) {
                $query->where('payment_method', $this->payment_method);
            })
            ->paginate(10);

        return view('livewire.admin.receipts.payment.payment-voucher-table', [
            'vouchers' => $vouchers,
        ]);
    }
}
