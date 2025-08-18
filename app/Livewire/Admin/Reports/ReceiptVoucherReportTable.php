<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use App\Models\ReceiptVoucher;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReceiptVouchersExport; // سننشئه لاحقًا
use Livewire\WithPagination;

class ReceiptVoucherReportTable extends Component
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
        $query = ReceiptVoucher::with('legalCase', 'creator');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('receipt_number', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('legalCase', function ($q2) {
                      $q2->where('case_number', 'like', '%' . $this->search . '%')
                         ->orWhere('case_name', 'like', '%' . $this->search . '%');
                  });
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
        $fileName = "تقرير_سندات_القبض_{$dateTime}.xlsx";

        return Excel::download(new ReceiptVouchersExport($data), $fileName);
    }

    public function render()
    {
        $receipts = $this->getQuery()->paginate($this->perPage);

        return view('livewire.admin.reports.receipt-voucher-report-table', compact('receipts'));
    }
}
