<?php

namespace App\Livewire\Admin\LegalCases;

use App\Models\LegalCase;
use Livewire\Component;
use Livewire\WithPagination;

class CaseArchiveTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['caseDeleted' => 'render', 'caseUnarchived' => 'render'];


    // function to unarchive a case
    public function unarchiveCase($caseId)
    {
        $case = LegalCase::find($caseId);
        if ($case) {
            $case->archived = false; // Assuming 'archived' is a boolean field
            $case->save();
            $this->dispatch('toast', 'تم إلغاء أرشفة القضية بنجاح.', 'warning'); // Emit a toast notification
            $this->dispatch('caseUnarchived'); // Emit an event to refresh the table
        }
    }

    public function render()
    {
        $cases = LegalCase::archived()
            ->latest()
            ->paginate(10);

        return view('livewire.admin.legal-cases.case-archive-table', compact('cases'));
    }
}
