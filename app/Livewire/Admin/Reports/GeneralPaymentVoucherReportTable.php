<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\GeneralPaymentVoucher;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralPaymentVouchersExport; // سننشئه لاحقًا

class GeneralPaymentVoucherReportTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterDateFrom;
    public $filterDateTo;
    public $perPage = 15;

    public $sortField = 'payment_date';
    public $sortDirection = 'desc';



    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    private function getQuery()
    {
        $query = GeneralPaymentVoucher::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('payment_number', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhere('to', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterDateFrom) {
            $query->whereDate('payment_date', '>=', $this->filterDateFrom);
        }

        if ($this->filterDateTo) {
            $query->whereDate('payment_date', '<=', $this->filterDateTo);
        }

        return $query->orderBy($this->sortField, $this->sortDirection);
    }

    public function exportExcel()
    {
        $data = $this->getQuery()->get();
        $dateTime = Carbon::now()->format('Y-m-d_H-i-s');
        $fileName = "تقرير_سندات_الصرف_العامة_{$dateTime}.xlsx";

        return Excel::download(new GeneralPaymentVouchersExport($data), $fileName);
    }

    public function render()
    {
        $payments = $this->getQuery()->paginate($this->perPage);

        return view('livewire.admin.reports.general-payment-voucher-report-table', compact('payments'));
    }
}
