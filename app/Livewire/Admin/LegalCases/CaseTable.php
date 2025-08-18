<?php

namespace App\Livewire\Admin\LegalCases;

use App\Models\LegalCase;
use Livewire\Component;
use Livewire\WithPagination;

class CaseTable extends Component
{
    use WithPagination;
    public $status = '';
    public $court = '';
    public $sessionDate = '';
    public $clientName = '';

    protected $listeners = ['caseDeleted' => 'render'];


    protected $paginationTheme = 'bootstrap'; // إذا كنت تستخدم Bootstrap

    public function render()
    {
        $cases = LegalCase::active() // ✅ فقط القضايا غير المؤرشفة
            ->when($this->status, fn($q) => $q->where('case_status', $this->status))
            ->when($this->court, fn($q) => $q->where('court_name', 'like', '%' . $this->court . '%'))
            ->when($this->sessionDate, fn($q) => $q->whereDate('first_session', $this->sessionDate))
            ->when($this->clientName, fn($q) => $q->where('client_name', 'like', '%' . $this->clientName . '%'))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.legal-cases.case-table', compact('cases'));
    }
}
