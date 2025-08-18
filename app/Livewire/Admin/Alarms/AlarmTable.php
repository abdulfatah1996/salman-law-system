<?php

namespace App\Livewire\Admin\Alarms;

use App\Models\Alarm;
use Livewire\Component;
use Livewire\WithPagination;

class AlarmTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';

    protected $listeners = [
        'alarmCreated' => '$refresh',
        'alarmUpdated' => '$refresh',
        'alarmDeleted' => '$refresh',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $alarms = Alarm::latest()
            ->where('title', 'like', "%{$this->search}%")
            ->orWhere('description', 'like', "%{$this->search}%")
            ->paginate(10);

        return view('livewire.admin.alarms.alarm-table', [
            'alarms' => $alarms,
        ]);
    }
}
