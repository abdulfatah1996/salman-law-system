<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class CasesByStatusChart extends Component
{
    public array $labels = [];
    public array $series = [];

    public function mount(): void
    {
        // نجيب تجميع القضايا حسب الحالة، ونتعامل مع القيم الفارغة كـ "غير محدد"
        $rows = DB::table('legal_cases')
            ->selectRaw("COALESCE(NULLIF(TRIM(case_status), ''), 'undefined') as s, COUNT(*) as c")
            ->groupBy('s')
            ->orderByDesc('c')
            ->get();

        // ترجمة مبسطة للعناوين
        $translate = [
            'open'       => 'مفتوحة',
            'closed'     => 'مغلقة',
            'suspended'  => 'موقوفة',
            'undefined'  => 'غير محدد',
        ];

        $this->labels = $rows->map(function ($r) use ($translate) {
            return $translate[$r->s] ?? $r->s;
        })->toArray();

        $this->series = $rows->pluck('c')->toArray();
    }

    public function render()
    {
        return view('livewire.admin.dashboard.cases-by-status-chart');
    }
}
