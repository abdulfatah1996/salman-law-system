<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LegalCase;
use App\Models\ReceiptVoucher;
use App\Models\PaymentVoucher;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CaseProfitsExport;

class CaseProfitsReportTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;
    public $filterDateFrom;
    public $filterDateTo;
    public $sortField = 'case_number';
    public $sortDirection = 'asc';

    protected $queryString = ['search', 'page', 'perPage', 'filterDateFrom', 'filterDateTo', 'sortField', 'sortDirection'];

    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingPerPage()
    {
        $this->resetPage();
    }
    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }
    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function getRows()
    {
        $cases = LegalCase::query()
            ->when($this->search, function ($q) {
                $s = $this->search;
                $q->where(function ($w) use ($s) {
                    $w->where('case_number', 'like', "%{$s}%")
                        ->orWhere('case_name', 'like', "%{$s}%")
                        ->orWhere('client_name', 'like', "%{$s}%")
                        ->orWhere('court_name', 'like', "%{$s}%");
                });
            })
            ->paginate($this->perPage);

        $dateFrom = $this->filterDateFrom ? date('Y-m-d', strtotime($this->filterDateFrom)) : null;
        $dateTo   = $this->filterDateTo   ? date('Y-m-d', strtotime($this->filterDateTo))   : null;

        $cases->getCollection()->transform(function ($case) use ($dateFrom, $dateTo) {
            $rv = ReceiptVoucher::where('legal_case_id', $case->id);
            if ($dateFrom) $rv->whereDate('receipt_date', '>=', $dateFrom);
            if ($dateTo)   $rv->whereDate('receipt_date', '<=', $dateTo);
            $totalReceived = (float) $rv->sum('amount');

            $pv = PaymentVoucher::where('legal_case_id', $case->id);
            if ($dateFrom) $pv->whereDate('payment_date', '>=', $dateFrom);
            if ($dateTo)   $pv->whereDate('payment_date', '<=', $dateTo);
            $totalPaid = (float) $pv->sum('amount');

            $case->total_received = $totalReceived;
            $case->total_paid     = $totalPaid;
            $case->profit         = $totalReceived - $totalPaid;

            return $case;
        });

        // فرز على المجموعة بعد الحساب
        $sorted = $cases->getCollection()->sortBy($this->sortField, SORT_REGULAR, $this->sortDirection === 'desc')->values();
        $cases->setCollection($sorted);

        return $cases;
    }

    public function exportExcel()
    {
        // نبني نفس عوامل التصفية الحالية
        $search    = $this->search;
        $dateFrom  = $this->filterDateFrom ? date('Y-m-d', strtotime($this->filterDateFrom)) : null;
        $dateTo    = $this->filterDateTo   ? date('Y-m-d', strtotime($this->filterDateTo))   : null;
        $sortField = $this->sortField;
        $sortDir   = $this->sortDirection;

        // صفحة فقط أو الكل (لو فعلت خيار "all" لاحقاً)
        $perPage   = $this->perPage;
        $page      = $this->getPage(); // Livewire method for current page

        $fileName = 'تقرير_أرباح_القضايا_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new CaseProfitsExport($search, $dateFrom, $dateTo, $sortField, $sortDir, $perPage, $page),
            $fileName
        );
    }

    public function render()
    {
        $rows = $this->getRows();
        return view('livewire.admin.reports.case-profits-report-table', compact('rows'));
    }
}
