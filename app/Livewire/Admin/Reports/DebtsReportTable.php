<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LegalCase;
use Maatwebsite\Excel\Facades\Excel;             // << أضف هذا
use App\Exports\DebtsExport;                    // << وأضف هذا

class DebtsReportTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 15;

    public function exportExcel()               // << الدالة المطلوبة
    {
        // نفس منطق الاستعلام المستخدم في render()
        $query = LegalCase::with(['invoices', 'receiptVouchers', 'paymentVouchers']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('client_name', 'like', '%' . $this->search . '%')
                    ->orWhere('client_phone', 'like', '%' . $this->search . '%');
            });
        }

        // نصدّر الصفحة الحالية فقط (مثل المعروض الآن)
        $cases = $query->paginate($this->perPage);

        $rows = $cases->getCollection()->map(function ($case) {
            $totalInvoices        = $case->invoices->sum('net_total');
            $totalReceiptVouchers = $case->receiptVouchers->sum('amount');
            $totalPaymentVouchers = $case->paymentVouchers->sum('amount');
            $finalBalance         = $totalInvoices + $totalPaymentVouchers - $totalReceiptVouchers;

            return [
                'client_name'            => $case->client_name,
                'client_phone'           => $case->client_phone,
                'total_invoices'         => $totalInvoices,
                'total_receipt_vouchers' => $totalReceiptVouchers,
                'total_payment_vouchers' => $totalPaymentVouchers,
                'final_balance'          => $finalBalance,
            ];
        });

        $file = 'تقرير_المديونيات_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new DebtsExport($rows, 'تقرير المديونيات'), $file);
    }

    public function render()
    {
        $query = LegalCase::with(['invoices', 'receiptVouchers', 'paymentVouchers']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('client_name', 'like', '%' . $this->search . '%')
                    ->orWhere('client_phone', 'like', '%' . $this->search . '%');
            });
        }

        $cases = $query->paginate($this->perPage);

        $cases->getCollection()->transform(function ($case) {
            $totalInvoices = $case->invoices->sum('net_total');             // إجمالي الفواتير
            $totalReceiptVouchers = $case->receiptVouchers->sum('amount');  // إجمالي سندات القبض
            $totalPaymentVouchers = $case->paymentVouchers->sum('amount');  // إجمالي سندات الصرف

            $case->totalInvoices = $totalInvoices;
            $case->totalReceiptVouchers = $totalReceiptVouchers;
            $case->totalPaymentVouchers = $totalPaymentVouchers;

            // الرصيد النهائي = إجمالي الفواتير + سندات الصرف - سندات القبض
            $case->finalBalance = $totalInvoices + $totalPaymentVouchers - $totalReceiptVouchers;

            return $case;
        });

        return view('livewire.admin.reports.debts-report-table', compact('cases'));
    }
}
