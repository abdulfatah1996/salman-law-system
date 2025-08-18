<?php

namespace App\Livewire\Admin\Alarms;

use App\Models\Alarm;
use Livewire\Component;

class EditAlarmModal extends Component
{
    public $show = false;

    public $alarm;
    public $alarmId;
    public $title, $description, $due_date, $is_done;
    public $days_before = 0; // New property for days_before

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
        $this->resetErrorBag();
        $this->show = true;

        $this->alarm = Alarm::findOrFail($this->alarmId);

        $this->title       = $this->alarm->title;
        $this->description = $this->alarm->description;
        $this->due_date    = $this->alarm->due_date?->format('Y-m-d');
        $this->is_done     = (int) $this->alarm->is_done; // ✅ مهم جداً
        $this->days_before = $this->alarm->days_before ?? 0; // Reset days_before to default value
    }


    public function closeModal()
    {
        $this->show = false;
    }

    public function update()
    {
        $this->validate();

        $this->alarm->update([
            'title'       => $this->title,
            'description' => $this->description,
            'due_date'    => $this->due_date,
            'is_done'     => $this->is_done,
            'days_before' => $this->days_before, // Save the days_before value
        ]);

        $this->dispatch('alarmUpdated');
        $this->closeModal();
        $this->dispatch('toast', 'تم تعديل المهمة بنجاح.', 'success');
    }

    public function render()
    {
        return view('livewire.admin.alarms.edit-alarm-modal');
    }
}
