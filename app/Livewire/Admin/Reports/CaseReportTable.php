<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use App\Models\LegalCase;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CasesExport;

class CaseReportTable extends Component
{
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $sortField = 'case_number';
    public $sortDirection = 'asc';

    public $filterStatus = null;
    public $filterCourt = null;
    public $filterDateFrom = null;
    public $filterDateTo = null;

    public $perPage = 15;


    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    private function getCasesQuery()
    {
        $query = LegalCase::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('case_number', 'like', '%' . $this->search . '%')
                    ->orWhere('case_name', 'like', '%' . $this->search . '%')
                    ->orWhere('court_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus) {
            $query->where('case_status', $this->filterStatus);
        }

        if ($this->filterCourt) {
            $query->where('court_name', $this->filterCourt);
        }

        if ($this->filterDateFrom) {
            $query->whereDate('created_at', '>=', $this->filterDateFrom);
        }

        if ($this->filterDateTo) {
            $query->whereDate('created_at', '<=', $this->filterDateTo);
        }

        return $query->orderBy($this->sortField, $this->sortDirection);
    }


    public function exportExcel()
    {
        $cases = $this->getCasesQuery()->take($this->perPage)->get();

        $dateTime = Carbon::now()->format('Y-m-d_H-i-s');
        $fileName = "تقرير_القضايا_{$dateTime}.xlsx";

        return Excel::download(new CasesExport($cases, 'تقرير القضايا'), $fileName);
    }


    public function render()
    {
        $cases = $this->getCasesQuery()->take($this->perPage)->get();
        $courts = LegalCase::select('court_name')->distinct()->pluck('court_name');

        return view('livewire.admin.reports.case-report-table', compact('cases', 'courts'));
    }
}
