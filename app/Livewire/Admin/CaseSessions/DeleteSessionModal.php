<?php

namespace App\Livewire\Admin\CaseSessions;

use Livewire\Component;
use App\Models\CaseSession;

class DeleteSessionModal extends Component
{
    public $show = false;

    public $sessionId;
    public $session_number;
    public $session_notes;
    public $case_number;

    public function mount($sessionId)
    {
        $this->sessionId = $sessionId;

        $session = CaseSession::with('case')->findOrFail($sessionId);

        $this->session_number = $session->id;
        $this->session_notes = $session->notes ?: 'بدون ملاحظات';
        $this->case_number = $session->case->case_number ?? '-';
    }

    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->reset('show');
    }

    public function delete()
    {
        CaseSession::find($this->sessionId)?->delete();

        $this->dispatch('sessionDeleted');
        $this->dispatch('toast', 'تم حذف الجلسة بنجاح', 'danger');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.case-sessions.delete-session-modal');
    }
}
