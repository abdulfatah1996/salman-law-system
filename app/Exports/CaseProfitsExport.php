<?php

namespace App\Exports;

use App\Models\LegalCase;
use App\Models\ReceiptVoucher;
use App\Models\PaymentVoucher;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
// (اختياري) حجم أعمدة تلقائي
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CaseProfitsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected ?string $search;
    protected ?string $dateFrom;
    protected ?string $dateTo;
    protected string $sortField;
    protected string $sortDir;
    /** @var int|string $perPage رقم/كلمة all */
    protected $perPage;
    protected int $page;

    public function __construct($search, $dateFrom, $dateTo, $sortField = 'case_number', $sortDir = 'asc', $perPage = 10, $page = 1)
    {
        $this->search    = $search;
        $this->dateFrom  = $dateFrom;
        $this->dateTo    = $dateTo;
        $this->sortField = $sortField ?: 'case_number';
        $this->sortDir   = strtolower($sortDir) === 'desc' ? 'desc' : 'asc';
        $this->perPage   = $perPage;
        $this->page      = (int) $page ?: 1;
    }

    public function collection()
    {
        // نفس منطق getRows() لكن لإخراج نتائج للتصدير
        $base = LegalCase::query()
            ->when($this->search, function ($q) {
                $s = $this->search;
                $q->where(function ($w) use ($s) {
                    $w->where('case_number', 'like', "%{$s}%")
                      ->orWhere('case_name', 'like', "%{$s}%")
                      ->orWhere('client_name', 'like', "%{$s}%")
                      ->orWhere('court_name', 'like', "%{$s}%");
                });
            });

        // اجلب كل السجلات لو perPage = all، وإلا اجلب الصفحة الحالية فقط
        if ($this->perPage === 'all') {
            $cases = $base->get();
        } else {
            $perPage = (int) $this->perPage ?: 10;
            $cases   = $base->paginate($perPage, ['*'], 'page', $this->page)->getCollection();
        }

        // حساب القيم
        $computed = $cases->map(function ($case) {
            $rv = ReceiptVoucher::where('legal_case_id', $case->id);
            if ($this->dateFrom) $rv->whereDate('receipt_date', '>=', $this->dateFrom);
            if ($this->dateTo)   $rv->whereDate('receipt_date', '<=', $this->dateTo);
            $totalReceived = (float) $rv->sum('amount');

            $pv = PaymentVoucher::where('legal_case_id', $case->id);
            if ($this->dateFrom) $pv->whereDate('payment_date', '>=', $this->dateFrom);
            if ($this->dateTo)   $pv->whereDate('payment_date', '<=', $this->dateTo);
            $totalPaid = (float) $pv->sum('amount');

            return [
                'case_number'    => $case->case_number,
                'case_name'      => $case->case_name,
                'client_name'    => $case->client_name,
                'court_name'     => $case->court_name,
                'total_received' => $totalReceived,
                'total_paid'     => $totalPaid,
                'profit'         => $totalReceived - $totalPaid,
            ];
        });

        // الفرز حسب الحقل المختار
        $computed = $computed->sortBy($this->sortField, SORT_REGULAR, $this->sortDir === 'desc')->values();

        return new Collection($computed);
    }

    public function headings(): array
    {
        return [
            'رقم القضية',
            'اسم القضية',
            'اسم العميل',
            'المحكمة',
            'إجمالي المقبوض',
            'إجمالي المصروف',
            'الربح',
        ];
    }
}
