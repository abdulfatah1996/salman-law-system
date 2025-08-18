<?php

namespace App\Exports;

use App\Models\LegalCase;
use App\Models\ReceiptVoucher;
use App\Models\PaymentVoucher;
use App\Models\GeneralReceiptVoucher;
use App\Models\GeneralPaymentVoucher;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BalancesReportExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        public ?string $search     = null,
        public ?string $dateFrom   = null,
        public ?string $dateTo     = null,
        public ?string $sortField  = 'client_name',
        public string  $sortDir    = 'asc',
        public mixed   $perPage    = 10,   // رقم أو 'all'
        public int     $page       = 1
    ) {}

    public function collection()
    {
        // 1) ابني قائمة العملاء من القضايا + السندات العامة
        $clientsFromCases = LegalCase::query()
            ->select('client_name', 'client_phone')
            ->when($this->search, function ($q) {
                $s = $this->search;
                $q->where(function ($w) use ($s) {
                    $w->where('client_name', 'like', "%{$s}%")
                      ->orWhere('client_phone', 'like', "%{$s}%");
                });
            })
            ->groupBy('client_name', 'client_phone')
            ->get()
            ->map(fn ($c) => [
                'client_name'  => trim((string)$c->client_name),
                'client_phone' => trim((string)$c->client_phone),
            ]);

        $clientsFromGR = GeneralReceiptVoucher::query()
            ->when($this->search, fn($q) => $q->where('received_from', 'like', "%{$this->search}%"))
            ->select('received_from')
            ->groupBy('received_from')
            ->pluck('received_from')
            ->map(fn ($name) => [
                'client_name'  => trim((string)$name),
                'client_phone' => '',
            ]);

        $clientsFromGP = GeneralPaymentVoucher::query()
            ->when($this->search, fn($q) => $q->whereRaw('`to` LIKE ?', ["%{$this->search}%"]))
            ->select('to')
            ->groupBy('to')
            ->pluck('to')
            ->map(fn ($name) => [
                'client_name'  => trim((string)$name),
                'client_phone' => '',
            ]);

        $clients = collect()
            ->merge($clientsFromCases)
            ->merge($clientsFromGR)
            ->merge($clientsFromGP)
            ->unique(fn ($r) => mb_strtolower($r['client_name']) . '|' . $r['client_phone'])
            ->values();

        // 2) حدّد مجموعة التصدير: الصفحة الحالية أو الكل
        if ($this->perPage === 'all') {
            $pageClients = $clients;
        } else {
            $perPage = (int) $this->perPage ?: 10;
            $offset  = max(0, ($this->page - 1) * $perPage);
            $pageClients = $clients->slice($offset, $perPage)->values();
        }

        // 3) احسب الأرقام لكل عميل
        $rows = $pageClients->map(function ($c) {
            $name  = $c['client_name'];
            $phone = $c['client_phone'];

            // كل قضايا العميل
            $caseIds = LegalCase::query()
                ->when(!empty($phone), fn($q) => $q->where('client_phone', $phone))
                ->when(empty($phone),  fn($q) => $q->where('client_name',  $name))
                ->pluck('id');

            // سندات قبض/صرف القضايا مع فلاتر التاريخ
            $rv = ReceiptVoucher::query()
                ->when($caseIds->isNotEmpty(), fn($q) => $q->whereIn('legal_case_id', $caseIds));
            if ($this->dateFrom) $rv->whereDate('receipt_date', '>=', $this->dateFrom);
            if ($this->dateTo)   $rv->whereDate('receipt_date', '<=', $this->dateTo);
            $caseReceipts = (float) $rv->sum('amount');

            $pv = PaymentVoucher::query()
                ->when($caseIds->isNotEmpty(), fn($q) => $q->whereIn('legal_case_id', $caseIds));
            if ($this->dateFrom) $pv->whereDate('payment_date', '>=', $this->dateFrom);
            if ($this->dateTo)   $pv->whereDate('payment_date', '<=', $this->dateTo);
            $casePayments = (float) $pv->sum('amount');

            // السندات العامة (قبض/صرف) مع فلاتر التاريخ
            $gr = GeneralReceiptVoucher::where('received_from', 'like', "%{$name}%");
            if ($this->dateFrom) $gr->whereDate('receipt_date', '>=', $this->dateFrom);
            if ($this->dateTo)   $gr->whereDate('receipt_date', '<=', $this->dateTo);
            $generalReceipts = (float) $gr->sum('amount');

            $gp = GeneralPaymentVoucher::whereRaw('`to` LIKE ?', ["%{$name}%"]);
            if ($this->dateFrom) $gp->whereDate('payment_date', '>=', $this->dateFrom);
            if ($this->dateTo)   $gp->whereDate('payment_date', '<=', $this->dateTo);
            $generalPayments = (float) $gp->sum('amount');

            $totalReceived = $caseReceipts + $generalReceipts;
            $totalPaid     = $casePayments + $generalPayments;
            $balance       = $totalReceived - $totalPaid;

            return [
                'client_name'    => $name,
                'client_phone'   => $phone,
                'cases_count'    => $caseIds->count(),
                'total_received' => $totalReceived,
                'total_paid'     => $totalPaid,
                'balance'        => $balance,
            ];
        });

        // 4) فرز النتائج حسب اختيارك
        $field = $this->sortField ?: 'client_name';
        $desc  = strtolower($this->sortDir) === 'desc';
        $rows  = $rows->sortBy($field, SORT_REGULAR, $desc)->values();

        return new Collection($rows);
    }

    public function headings(): array
    {
        return [
            'اسم العميل',
            'الهاتف',
            'عدد القضايا',
            'إجمالي المقبوض',
            'إجمالي المصروف',
            'الرصيد',
        ];
    }
}
