<?php

namespace App\Livewire\Admin\Alarms;

use App\Models\Alarm;
use Livewire\Component;
use Illuminate\Support\Carbon;

class AlarmsAndNotifications extends Component
{
    public $alarms = [];

    public function loadAlarms()
    {
        $today = now()->startOfDay();

        $this->alarms = Alarm::where('is_done', false)
            ->get()
            ->filter(function ($alarm) use ($today) {
                // احسب تاريخ التنبيه = تاريخ الاستحقاق - عدد الأيام قبل التذكير
                $reminderDate = Carbon::parse($alarm->due_date)->subDays($alarm->days_before)->startOfDay();

                // فقط نُظهر التنبيه إذا اليوم يساوي تاريخ التذكير أو اليوم بعده
                return $today->greaterThanOrEqualTo($reminderDate);
            })
            ->map(function ($alarm) use ($today) {
                $due = Carbon::parse($alarm->due_date)->startOfDay();

                if ($due->lt($today)) {
                    $type = 'danger';
                    $icon = 'bx-error';
                    $text = "⚠️ تأخرت المهمة: {$alarm->title}";
                    $timeText = $due->diffForHumans($today, ['parts' => 1]) . ' مضت';
                } elseif ($due->equalTo($today)) {
                    $type = 'warning';
                    $icon = 'bx-time-five';
                    $text = "📌 المهمة اليوم: {$alarm->title}";
                    $timeText = 'اليوم';
                } else {
                    $type = 'success';
                    $icon = 'bx-bell';
                    $text = "⏰ تذكير مبكر: {$alarm->title}";
                    $timeText = 'بعد ' . $today->diffInDays($due) . ' يوم';
                }

                return (object)[
                    'type'     => $type,
                    'icon'     => $icon,
                    'text'     => $text,
                    'timeText' => $timeText,
                ];
            })
            ->values(); // لتصفية الفهارس بعد filter
    }


    public function mount()
    {
        $this->loadAlarms();
    }

    public function render()
    {
        return view('livewire.admin.alarms.alarms-and-notifications');
    }
}
