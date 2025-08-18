<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TopClients extends Component
{
    public int $uniqueThis = 0;
    public int $uniquePrev = 0;
    public float $uniqueChange = 0.0;

    public int $totalCasesThis = 0;

    /** @var array<int, array{label:string, count:int, percent:float, color:string}> */
    public array $topList = [];

    /** @var array<int, array{width:float, color:string}> */
    public array $bars = [];

    public function mount(): void
    {
        $now = Carbon::now();

        // حدود الشهر الحالي والماضي
        $startThis = $now->copy()->startOfMonth()->startOfDay();
        $endThis   = $now->copy()->endOfMonth()->endOfDay();

        $startPrev = $now->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay();
        $endPrev   = $now->copy()->subMonthNoOverflow()->endOfMonth()->endOfDay();

        // إجمالي قضايا هذا الشهر (للاحتساب النسبي)
        $this->totalCasesThis = (int) DB::table('legal_cases')
            ->whereBetween('created_at', [$startThis, $endThis])
            ->count();

        // العملاء المميزون (distinct name+phone) هذا الشهر
        $this->uniqueThis = (int) DB::table('legal_cases')
            ->select('client_name', 'client_phone')
            ->whereBetween('created_at', [$startThis, $endThis])
            ->whereNotNull('client_name')->where(DB::raw("TRIM(client_name)"), '!=', '')
            ->whereNotNull('client_phone')->where(DB::raw("TRIM(client_phone)"), '!=', '')
            ->groupBy('client_name', 'client_phone')
            ->get()->count();

        // الشهر الماضي
        $this->uniquePrev = (int) DB::table('legal_cases')
            ->select('client_name', 'client_phone')
            ->whereBetween('created_at', [$startPrev, $endPrev])
            ->whereNotNull('client_name')->where(DB::raw("TRIM(client_name)"), '!=', '')
            ->whereNotNull('client_phone')->where(DB::raw("TRIM(client_phone)"), '!=', '')
            ->groupBy('client_name', 'client_phone')
            ->get()->count();

        // نسبة التغير
        $this->uniqueChange = $this->pct($this->uniqueThis, $this->uniquePrev);

        // أعلى العملاء هذا الشهر (حسب عدد القضايا)
        $rows = DB::table('legal_cases')
            ->selectRaw("
                COALESCE(NULLIF(TRIM(client_name),''),'غير مُسمّى') as name,
                COALESCE(NULLIF(TRIM(client_phone),''),'-') as phone,
                COUNT(*) as cnt
            ")
            ->whereBetween('created_at', [$startThis, $endThis])
            ->groupBy('name', 'phone')
            ->orderByDesc('cnt')
            ->limit(5) // سنأخذ 4 + أخرى
            ->get();

        // حضّر Top 4 + "أخرى"
        $colors = ['text-primary','text-info','text-success','text-warning'];
        $barBg  = ['bg-primary','bg-info','bg-success','bg-warning','bg-danger'];

        $topFour = $rows->take(4);
        $sumTop4 = (int) $topFour->sum('cnt');
        $otherCnt = max(0, $this->totalCasesThis - $sumTop4);

        $list = [];
        $bars = [];

        $total = max(1, $this->totalCasesThis); // لتجنب القسمة على صفر

        foreach ($topFour->values() as $i => $r) {
            $label = trim($r->name) . ($r->phone !== '-' ? ' (' . $r->phone . ')' : '');
            $percent = ($r->cnt / $total) * 100.0;

            $list[] = [
                'label'   => $label,
                'count'   => (int) $r->cnt,
                'percent' => $percent,
                'color'   => $colors[$i] ?? 'text-primary',
            ];

            $bars[] = [
                'width' => $percent,
                'color' => $barBg[$i] ?? 'bg-primary',
            ];
        }

        // أضف "أخرى" كالشريط الخامس إن وُجدت بقية
        $otherPercent = ($otherCnt / $total) * 100.0;
        $bars[] = [
            'width' => $otherPercent,
            'color' => $barBg[4], // bg-danger
        ];

        if ($otherCnt > 0) {
            $list[] = [
                'label'   => 'أخرى',
                'count'   => $otherCnt,
                'percent' => $otherPercent,
                'color'   => 'text-danger',
            ];
        }

        // قصّ القائمة إلى 5 عناصر بالحد الأقصى (4 + أخرى)
        $this->topList = array_slice($list, 0, 5);
        // وتأكد أنّ البارات دائمًا 5 (حتى لو صفر)
        $this->bars = array_slice($bars, 0, 5);
    }

    private function pct(int|float $cur, int|float $prev): float
    {
        if ($prev == 0) return $cur > 0 ? 100.0 : 0.0;
        return (($cur - $prev) / $prev) * 100.0;
    }

    public function render()
    {
        return view('livewire.admin.dashboard.top-clients');
    }
}
