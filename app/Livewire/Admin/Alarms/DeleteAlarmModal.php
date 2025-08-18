<?php

namespace App\Livewire\Admin\Alarms;

use App\Models\Alarm;
use Livewire\Component;

class DeleteAlarmModal extends Component
{
    public $show = false;
    public Alarm $alarm;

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
        $this->alarm->delete();
        $this->dispatch('alarmDeleted');
        $this->closeModal();
        session()->flash('success', 'تم حذف المهمة بنجاح.');
    }

    public function render()
    {
        return view('livewire.admin.alarms.delete-alarm-modal');
    }
}
