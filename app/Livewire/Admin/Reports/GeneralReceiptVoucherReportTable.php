<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\GeneralReceiptVoucher;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralReceiptVouchersExport; // سننشئه لاحقًا

class GeneralReceiptVoucherReportTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterDateFrom;
    public $filterDateTo;
    public $perPage = 15;

    public $sortField = 'receipt_date';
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
        $query = GeneralReceiptVoucher::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('receipt_number', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterDateFrom) {
            $query->whereDate('receipt_date', '>=', $this->filterDateFrom);
        }

        if ($this->filterDateTo) {
            $query->whereDate('receipt_date', '<=', $this->filterDateTo);
        }

        return $query->orderBy($this->sortField, $this->sortDirection);
    }

    public function exportExcel()
    {
        $data = $this->getQuery()->get();
        $dateTime = Carbon::now()->format('Y-m-d_H-i-s');
        $fileName = "تقرير_سندات_القبض_العامة_{$dateTime}.xlsx";

        return Excel::download(new GeneralReceiptVouchersExport($data), $fileName);
    }

    public function render()
    {
        $receipts = $this->getQuery()->paginate($this->perPage);

        return view('livewire.admin.reports.general-receipt-voucher-report-table', compact('receipts'));
    }
}
