<?php

namespace App\Livewire\Admin\CaseSessions;

use Livewire\Component;
use App\Models\CaseSession;
use Carbon\Carbon;

class EditSessionModal extends Component
{
    public $show = false;
    public CaseSession $session;

    public $session_date;
    public $session_time;
    public $location;
    public $notes;

    protected $rules = [
        'session_date'  => 'required|date',
        'session_time'  => 'required|date_format:H:i',
        'location'      => 'required|string|max:255',
        'notes'         => 'nullable|string',
    ];

    protected $messages = [
        'session_date.required'  => 'تاريخ الجلسة مطلوب.',
        'session_time.required'  => 'الوقت مطلوب.',
        'session_time.date_format' => 'الوقت يجب أن يكون بصيغة صحيحة (ساعة:دقيقة).',
        'location.required'      => 'الموقع مطلوب.',
        'notes.string'           => 'الملاحظات يجب أن تكون نصاً.',
    ];

    public function mount(CaseSession $session)
    {
        $this->session = $session;

        $this->session_date = optional($session->session_date)->format('Y-m-d');

        // ✅ إزالة الثواني من الوقت
        $this->session_time = \Carbon\Carbon::parse($session->session_time)->format('H:i');

        $this->location = $session->location;
        $this->notes    = $session->notes;
    }



    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function update()
    {
        $this->validate();

        $this->session->update([
            'session_date'  => $this->session_date,
            'session_time'  => $this->session_time,
            'location'      => $this->location,
            'notes'         => $this->notes,
        ]);

        $this->dispatch('sessionUpdated');
        $this->dispatch('refreshSessions');
        $this->dispatch('toast', 'تم تحديث الجلسة بنجاح', 'secondary');
        $this->reset(['show', 'session_date', 'session_time', 'location', 'notes']);

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.case-sessions.edit-session-modal');
    }
}
