<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\LegalCase;

class StatsCards extends Component
{
    public int $thisMonthCases = 0;
    public int $lastMonthCases = 0;

    // Net flow
    public float $thisMonthReceipts = 0.0;
    public float $thisMonthPayments = 0.0;
    public float $lastMonthReceipts  = 0.0;
    public float $lastMonthPayments  = 0.0;
    public float $netThisMonth = 0.0;
    public float $netLastMonth = 0.0;

    // Sessions
    public int $sessionsThisWeek = 0;
    public int $sessionsLastWeek = 0;

    protected function pctChange(float|int $current, float|int $previous): float
    {
        if ($previous == 0) {
            if ($current == 0) return 0.0;
            return $current > 0 ? 100.0 : -100.0;
        }
        return (($current - $previous) / $previous) * 100.0;
    }

    private function sumInRange(string $table, string $dateCol, Carbon $start, Carbon $end): float
    {
        // وجود الجدول وعمودي التاريخ والمبلغ
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, $dateCol) || !Schema::hasColumn($table, 'amount')) {
            return 0.0;
        }

        $q = DB::table($table)
            ->whereNotNull($dateCol)
            ->whereBetween($dateCol, [$start, $end]);

        // دعم soft deletes إن وجد
        if (Schema::hasColumn($table, 'deleted_at')) {
            $q->whereNull('deleted_at');
        }

        return (float) $q->sum('amount');
    }

    private function sessionsCountInRange(Carbon $start, Carbon $end): int
    {
        $table = 'case_sessions';
        if (!Schema::hasTable($table)) return 0;

        // جرّب أعمدة تاريخ شائعة
        $candidates = ['session_date', 'date', 'hearing_date', 'session_at', 'scheduled_for'];
        $dateCol = null;
        foreach ($candidates as $c) {
            if (Schema::hasColumn($table, $c)) { $dateCol = $c; break; }
        }
        if (!$dateCol) return 0;

        $q = DB::table($table)->whereBetween($dateCol, [$start, $end]);

        if (Schema::hasColumn($table, 'deleted_at')) {
            $q->whereNull('deleted_at');
        }

        return (int) $q->count();
    }

    public function mount(): void
    {
        $now = Carbon::now();

        // حدود الشهر الحالي/الماضي (مرّة واحدة)
        $startThis = $now->copy()->startOfMonth()->startOfDay();
        $endThis   = $now->copy()->endOfMonth()->endOfDay();

        $startLast = $now->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay();
        $endLast   = $now->copy()->subMonthNoOverflow()->endOfMonth()->endOfDay();

        // القضايا المضافة خلال كل شهر (حسب created_at)
        $this->thisMonthCases = (int) LegalCase::whereBetween('created_at', [$startThis, $endThis])->count();
        $this->lastMonthCases = (int) LegalCase::whereBetween('created_at', [$startLast, $endLast])->count();

        // المقبوض (قيد + عام)
        $this->thisMonthReceipts =
            $this->sumInRange('receipt_vouchers', 'receipt_date', $startThis, $endThis) +
            $this->sumInRange('general_receipt_vouchers', 'receipt_date', $startThis, $endThis);

        $this->lastMonthReceipts =
            $this->sumInRange('receipt_vouchers', 'receipt_date', $startLast, $endLast) +
            $this->sumInRange('general_receipt_vouchers', 'receipt_date', $startLast, $endLast);

        // المصروف (قيد + عام)
        $this->thisMonthPayments =
            $this->sumInRange('payment_vouchers', 'payment_date', $startThis, $endThis) +
            $this->sumInRange('general_payment_vouchers', 'payment_date', $startThis, $endThis);

        $this->lastMonthPayments =
            $this->sumInRange('payment_vouchers', 'payment_date', $startLast, $endLast) +
            $this->sumInRange('general_payment_vouchers', 'payment_date', $startLast, $endLast);

        // صافي التدفق
        $this->netThisMonth = $this->thisMonthReceipts - $this->thisMonthPayments;
        $this->netLastMonth = $this->lastMonthReceipts - $this->lastMonthPayments;

        // أسبوعي (جلسات) — Laravel يعتبر بداية الأسبوع الإثنين افتراضيًا
        $startWeek     = $now->copy()->startOfWeek()->startOfDay();
        $endWeek       = $now->copy()->endOfWeek()->endOfDay();
        $startPrevWeek = $now->copy()->subWeek()->startOfWeek()->startOfDay();
        $endPrevWeek   = $now->copy()->subWeek()->endOfWeek()->endOfDay();

        $this->sessionsThisWeek = $this->sessionsCountInRange($startWeek, $endWeek);
        $this->sessionsLastWeek = $this->sessionsCountInRange($startPrevWeek, $endPrevWeek);
    }

    public function render()
    {
        return view('livewire.admin.dashboard.stats-cards', [
            'changeNet'       => $this->pctChange($this->netThisMonth, $this->netLastMonth),
            'changeSessions'  => $this->pctChange($this->sessionsThisWeek, $this->sessionsLastWeek),
            'changeCases'     => $this->pctChange($this->thisMonthCases, $this->lastMonthCases),
        ]);
    }
}
