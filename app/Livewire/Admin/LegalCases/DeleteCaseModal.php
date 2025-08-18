<?php

namespace App\Livewire\Admin\LegalCases;

use App\Models\LegalCase;
use Livewire\Component;

class DeleteCaseModal extends Component
{
    public $caseId;
    public $show = false;
    public $case_number, $case_name;


    public function mount($caseId)
    {
        $this->caseId = $caseId;

        $case = LegalCase::findOrFail($caseId);
        $this->case_number = $case->case_number;
        $this->case_name = $case->case_name;
    }

    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function delete()
    {
        $case = LegalCase::findOrFail($this->caseId);
        $case->delete();

        $this->dispatch('toast', "تم حذف القضية رقم {$this->case_number} ({$this->case_name}) بنجاح", 'success');
        $this->dispatch('caseDeleted');

        $this->show = false;
    }

    public function render()
    {
        return view('livewire.admin.legal-cases.delete-case-modal');
    }
}
