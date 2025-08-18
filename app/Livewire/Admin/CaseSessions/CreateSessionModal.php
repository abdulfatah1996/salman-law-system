<?php

namespace App\Livewire\Admin\CaseSessions;

use Livewire\Component;
use App\Models\CaseSession;
use App\Models\LegalCase;
use Carbon\Carbon;

class CreateSessionModal extends Component
{
    public $show = false;
    public $case;

    public $session_date;
    public $session_time; // ✅ الاسم متطابق مع قاعدة البيانات
    public $location;
    public $notes;

    protected $rules = [
        'session_date' => 'required|date',
        'session_time' => 'required|date_format:H:i', // ✅ نضيف تنسيق الوقت
        'location'     => 'required|string|max:255',
        'notes'        => 'nullable|string',
    ];

    protected $messages = [
        'session_date.required'   => 'تاريخ الجلسة مطلوب.',
        'session_time.required'   => 'الوقت مطلوب.',
        'session_time.date_format'=> 'الوقت يجب أن يكون بصيغة صحيحة (ساعة:دقيقة).',
        'location.required'       => 'الموقع مطلوب.',
        'notes.string'            => 'الملاحظات يجب أن تكون نصاً.',
    ];

    protected $validationAttributes = [
        'session_date' => 'تاريخ الجلسة',
        'session_time' => 'الوقت',
        'location'     => 'الموقع',
        'notes'        => 'الملاحظات',
    ];

    public function mount($case)
    {
        $this->case = $case;
        $this->resetForm();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function save()
    {
        $this->validate();

        CaseSession::create([
            'legal_case_id' => $this->case['id'],
            'session_date'  => $this->session_date,
            'session_time'  => Carbon::createFromFormat('H:i', $this->session_time)->format('H:i:s'), // ✅ لحفظه بصيغة وقت
            'location'      => $this->location,
            'notes'         => $this->notes,
        ]);

        $this->dispatch('sessionCreated');
        $this->dispatch('toast', 'تم إنشاء الجلسة بنجاح', 'success');
        $this->closeModal();
    }

    private function resetForm()
    {
        $this->session_date = Carbon::now()->format('Y-m-d');
        $this->session_time = Carbon::now()->format('H:i');
        $this->location = '';
        $this->notes = '';
    }

    public function render()
    {
        return view('livewire.admin.case-sessions.create-session-modal');
    }
}
