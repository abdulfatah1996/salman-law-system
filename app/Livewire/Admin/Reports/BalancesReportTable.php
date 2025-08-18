<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Models\LegalCase;
use App\Models\ReceiptVoucher;          // سندات قبض (مرتبطة بقضية) - receipt_date
use App\Models\PaymentVoucher;          // سندات صرف (مرتبطة بقضية) - payment_date
use App\Models\GeneralReceiptVoucher;   // سندات قبض عامة - receipt_date
use App\Models\GeneralPaymentVoucher;   // سندات صرف عامة - payment_date
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BalancesReportExport;

class BalancesReportTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;
    public $filterDateFrom = null;
    public $filterDateTo   = null;

    // الفرز
    public ?string $sortField = null;
    public string  $sortDirection = 'asc';

    protected $queryString = [
        'search',
        'page',
        'perPage',
        'filterDateFrom',
        'filterDateTo',
        'sortField',
        'sortDirection',
    ];

    /* ====== Livewire hooks ====== */
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingPerPage()
    {
        $this->resetPage();
    }
    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }
    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    /* ====== أدوات ====== */
    private function applyDateRange($query, string $dateColumn)
    {
        return $query
            ->when($this->filterDateFrom, fn($q) => $q->whereDate($dateColumn, '>=', $this->filterDateFrom))
            ->when($this->filterDateTo,   fn($q) => $q->whereDate($dateColumn, '<=', $this->filterDateTo));
    }

    protected function buildClientsCollection(): Collection
    {
        // 1) من القضايا
        $fromCases = LegalCase::query()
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
            ->map(fn($c) => [
                'client_name'  => trim((string)$c->client_name),
                'client_phone' => trim((string)$c->client_phone),
            ]);

        // 2) من القبض العام: received_from
        $fromGeneralReceipts = GeneralReceiptVoucher::query()
            ->when($this->search, fn($q) => $q->where('received_from', 'like', "%{$this->search}%"))
            ->select('received_from')
            ->groupBy('received_from')
            ->pluck('received_from')
            ->map(fn($name) => [
                'client_name'  => trim((string)$name),
                'client_phone' => '',
            ]);

        // 3) من الصرف العام: `to` (محجوزة)
        $fromGeneralPayments = GeneralPaymentVoucher::query()
            ->when($this->search, fn($q) => $q->whereRaw('`to` LIKE ?', ["%{$this->search}%"]))
            ->select('to')
            ->groupBy('to')
            ->pluck('to')
            ->map(fn($name) => [
                'client_name'  => trim((string)$name),
                'client_phone' => '',
            ]);

        return collect()
            ->merge($fromCases)
            ->merge($fromGeneralReceipts)
            ->merge($fromGeneralPayments)
            ->unique(function ($row) {
                return mb_strtolower($row['client_name']) . '|' . $row['client_phone'];
            })
            ->values();
    }

    protected function paginateCollection(Collection $items): LengthAwarePaginator
    {
        $page = max(1, (int)($this->page ?? 1));

        // حالة "الكل"
        if ($this->perPage === 'all') {
            $perPage = max(1, $items->count()); // منع القسمة على صفر
            return new LengthAwarePaginator(
                $items->values(),
                $items->count(),
                $perPage,
                1,
                ['path' => request()->url(), 'query' => request()->query()]
            );
        }

        // الحالات العادية
        $perPage = (int)$this->perPage;
        if ($perPage <= 0) {
            $perPage = 10;
        }

        $slice = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $slice,
            $items->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    protected function calculateRow(array $client): array
    {
        $name  = $client['client_name'];
        $phone = $client['client_phone'];

        // قضايا العميل (الأولوية للهاتف إن وُجد)
        $caseIds = LegalCase::query()
            ->when(!empty($phone), fn($q) => $q->where('client_phone', $phone))
            ->when(empty($phone),  fn($q) => $q->where('client_name',  $name))
            ->pluck('id');

        // سندات القضايا
        $caseReceipts = $caseIds->isEmpty()
            ? 0.0
            : (float) $this->applyDateRange(
                ReceiptVoucher::whereIn('legal_case_id', $caseIds),
                'receipt_date'
            )->sum('amount');

        $casePayments = $caseIds->isEmpty()
            ? 0.0
            : (float) $this->applyDateRange(
                PaymentVoucher::whereIn('legal_case_id', $caseIds),
                'payment_date'
            )->sum('amount');

        // السندات العامة
        $generalReceipts = (float) $this->applyDateRange(
            GeneralReceiptVoucher::where('received_from', 'like', "%{$name}%"),
            'receipt_date'
        )->sum('amount');

        $generalPayments = (float) $this->applyDateRange(
            GeneralPaymentVoucher::whereRaw('`to` LIKE ?', ["%{$name}%"]),
            'payment_date'
        )->sum('amount');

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
    }

    protected function getRows(): LengthAwarePaginator
    {
        $clients = $this->buildClientsCollection();

        // جزّئ العملاء أولًا
        $paginatedClients = $this->paginateCollection($clients);

        // احسب نتائج الصفحة الحالية فقط
        $computed = $paginatedClients->getCollection()
            ->map(fn($c) => $this->calculateRow($c));

        // فرز داخل الصفحة الحالية (client-side sorting)
        if ($this->sortField) {
            $field = $this->sortField;
            $dir   = strtolower($this->sortDirection) === 'desc' ? 'desc' : 'asc';

            $computed = $computed->sortBy($field, SORT_NATURAL, $dir === 'desc')->values();
        }

        $paginatedClients->setCollection(collect($computed));

        return $paginatedClients;
    }

    /* ====== فرز الأعمدة ====== */
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        // ارجع لأول صفحة بعد تغيير الفرز
        $this->resetPage();
    }

    public function exportExcel()
    {
        $fileName = 'تقرير_الأرصدة_المستحقة_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new BalancesReportExport(
                search: $this->search,
                dateFrom: $this->filterDateFrom,
                dateTo: $this->filterDateTo,
                sortField: $this->sortField,
                sortDir: $this->sortDirection,
                perPage: $this->perPage,          // 'all' أو رقم
                page: (int) ($this->page ?? 1) // الصفحة الحالية
            ),
            $fileName
        );
    }

    public function render()
    {
        $rows = $this->getRows();
        return view('livewire.admin.reports.balances-report-table', compact('rows'));
    }
}
