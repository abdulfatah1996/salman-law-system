<?php

namespace App\Livewire\Admin\Alarms;

use App\Models\Alarm;
use Livewire\Component;

class CreateAlarmModal extends Component
{
    public $show = false;

    public $title, $description, $due_date, $is_done;
    public $days_before = 0;


    protected $rules = [
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date'    => 'required|date',
        'is_done'     => 'required|boolean',
        'days_before' => 'nullable|integer|min:0', // New validation rule for days_before
    ];

    protected $listeners = [
        'openModal' => 'openModal',
        'closeModal' => 'closeModal',
    ];

    //message for validation
    protected $validationAttributes = [
        'title'       => 'عنوان التنبيه',
        'description' => 'وصف التنبيه',
        'due_date'    => 'تاريخ الانتهاء',
        'is_done'     => 'حالة التنبيه',
        'days_before' => 'عدد الأيام قبل التذكير', // New attribute for days_before
    ];



    public function openModal()
    {
        $this->reset(['title', 'description', 'due_date', 'is_done']);
        $this->show = true;

        $this->title = 'عنوان التنبيه أو المهمة';
        $this->description = 'وصف التنبيه أو المهمة';
        $this->due_date = now()->format('Y-m-d');
        $this->is_done = 0;
        $this->days_before = 0; // Reset days_before to default value
    }


    public function closeModal()
    {
        $this->show = false;
    }

    public function store()
    {
        $this->validate();

        Alarm::create([
            'title'       => $this->title,
            'description' => $this->description,
            'due_date'    => $this->due_date,
            'is_done'     => $this->is_done,
            'days_before' => $this->days_before, // Save the days_before value
        ]);


        $this->dispatch('alarmCreated'); // لتحديث الجدول لاحقًا
        $this->dispatch('toast', 'تمت إضافة المهمة بنجاح.', 'success');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.alarms.create-alarm-modal');
    }
}
