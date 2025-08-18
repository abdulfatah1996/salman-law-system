<?php

namespace App\Livewire\Admin\CaseSessions;

use App\Models\CaseSession;
use App\Models\LegalCase;
use Livewire\Component;

class CaseSessionTable extends Component
{
    public $search = '';
    public $filteredCases = [];
    public $selectedCaseId;
    public $selectedCase = null;

    protected $listeners = ['sessionCreated' => 'refreshSessions', 'sessionDeleted' => 'refreshSessions' ,
        'sessionUpdated' => 'refreshSessions'];
    public function refreshSessions()
    {
        $this->selectedCase = LegalCase::find($this->selectedCaseId);
    }

    // عند تحميل الصفحة، نختار أول قضية تحتوي على جلسات
    public function mount()
    {
        $case = LegalCase::has('caseSessions')->latest()->first();

        if ($case) {
            $this->selectCase($case->id);
        }
    }

    // البحث الفوري عن القضايا
    public function updatedSearch($value)
    {
        $this->filteredCases = LegalCase::where('case_number', 'like', "%$value%")
            ->orWhere('case_name', 'like', "%$value%")
            ->limit(10)
            ->get();
    }

    // عند اختيار قضية من نتائج البحث
    public function selectCase($id)
    {
        $this->selectedCaseId = $id;
        $this->selectedCase = LegalCase::find($id);
        $this->search = '';
        $this->filteredCases = [];
    }

    // جلب الجلسات التابعة للقضية المحددة
    public function getSessionsProperty()
    {
        return $this->selectedCaseId
            ? CaseSession::where('legal_case_id', $this->selectedCaseId)->latest()->get()
            : collect();
    }

    public function render()
    {
        return view('livewire.admin.case-sessions.case-session-table', [
            'sessions' => $this->sessions,
            'selectedCase' => $this->selectedCase,
        ]);
    }
}
