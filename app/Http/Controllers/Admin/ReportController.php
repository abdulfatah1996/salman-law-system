<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use App\Models\ReceiptVoucher;
use App\Models\GeneralReceiptVoucher;
use App\Models\PaymentVoucher;
use App\Models\GeneralPaymentVoucher;


class ReportController extends Controller
{
    public function ReportCases()
    {
        // Logic to generate report for cases
        return view('admin.reports.cases');
    }
    public function printCasesReport(Request $request)
    {
        $query = LegalCase::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('case_number', 'like', "%{$search}%")
                    ->orWhere('case_name', 'like', "%{$search}%")
                    ->orWhere('court_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filterStatus')) {
            $query->where('case_status', $request->filterStatus);
        }

        if ($request->filled('filterCourt')) {
            $query->where('court_name', $request->filterCourt);
        }

        if ($request->filled('filterDateFrom')) {
            $query->whereDate('created_at', '>=', $request->filterDateFrom);
        }

        if ($request->filled('filterDateTo')) {
            $query->whereDate('created_at', '<=', $request->filterDateTo);
        }

        $cases = $query->get();

        return view('livewire.admin.reports.print.cases-table-print', compact('cases'));
    }


    //ReportReceiptVouchers
    public function ReportReceiptVouchers()
    {
        // Logic to generate report for receipt vouchers
        return view('admin.reports.receipt-vouchers');
    }

    public function printReceiptVouchersReport(Request $request)
    {
        $query = ReceiptVoucher::with('legalCase', 'creator');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('legalCase', function ($q2) use ($search) {
                        $q2->where('case_number', 'like', "%{$search}%")
                            ->orWhere('case_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('filterDateFrom')) {
            $query->whereDate('receipt_date', '>=', $request->filterDateFrom);
        }

        if ($request->filled('filterDateTo')) {
            $query->whereDate('receipt_date', '<=', $request->filterDateTo);
        }

        $receipts = $query->get();

        return view('livewire.admin.reports.print.receipt-vouchers-print', compact('receipts'));
    }


    // عرض صفحة تقرير سندات القبض العامة
    public function ReportGeneralReceiptVouchers()
    {
        // ترجع صفحة عرض التقرير (يمكن تضمين Livewire فيها لاحقاً)
        return view('admin.reports.general-receipt-vouchers');
    }

    // صفحة طباعة تقرير سندات القبض العامة مع الفلاتر
    public function printGeneralReceiptVouchersReport(Request $request)
    {
        $query = GeneralReceiptVoucher::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filterDateFrom')) {
            $query->whereDate('receipt_date', '>=', $request->filterDateFrom);
        }

        if ($request->filled('filterDateTo')) {
            $query->whereDate('receipt_date', '<=', $request->filterDateTo);
        }

        $receipts = $query->get();

        return view('livewire.admin.reports.print.general-receipt-vouchers-print', compact('receipts'));
    }



    public function ReportPaymentVouchers()
    {
        // ترجع صفحة عرض التقرير
        return view('admin.reports.payment-vouchers');
    }

    public function printPaymentVouchersReport(Request $request)
    {
        $query = PaymentVoucher::with('legalCase', 'creator');

        // فلترة البحث العام (رقم السند، وصف، رقم القضية، اسم القضية)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('legalCase', function ($q2) use ($search) {
                        $q2->where('case_number', 'like', "%{$search}%")
                            ->orWhere('case_name', 'like', "%{$search}%");
                    });
            });
        }

        // فلترة حسب تاريخ البداية
        if ($request->filled('filterDateFrom')) {
            $query->whereDate('payment_date', '>=', $request->filterDateFrom);
        }

        // فلترة حسب تاريخ النهاية
        if ($request->filled('filterDateTo')) {
            $query->whereDate('payment_date', '<=', $request->filterDateTo);
        }

        $payments = $query->get();

        return view('livewire.admin.reports.print.payment-vouchers-print', compact('payments'));
    }

    public function ReportGeneralPaymentVouchers()
    {
        // ترجع صفحة عرض التقرير (Blade + Livewire أو غيره)
        return view('admin.reports.general-payment-vouchers');
    }

    public function printGeneralPaymentVouchersReport(Request $request)
    {
        $query = GeneralPaymentVoucher::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('to', 'like', "%{$search}%");   // <-- أضف هذا السطر
            });
        }

        if ($request->filled('filterDateFrom')) {
            $query->whereDate('payment_date', '>=', $request->filterDateFrom);
        }

        if ($request->filled('filterDateTo')) {
            $query->whereDate('payment_date', '<=', $request->filterDateTo);
        }

        // لو في فلتر خاص بالجهة منفصل (مثلاً $request->filterTo)
        if ($request->filled('filterTo')) {
            $query->where('to', 'like', "%{$request->filterTo}%");
        }

        $payments = $query->get();

        return view('livewire.admin.reports.print.general-payment-vouchers-print', compact('payments'));
    }

    public function ReportDebts()
    {
        // ترجع صفحة عرض تقرير كشف المديونية
        return view('admin.reports.debts');
    }

    public function printDebtsReport(Request $request)
    {
        $query = LegalCase::with(['invoices', 'receiptVouchers']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                    ->orWhere('client_phone', 'like', "%{$search}%");
            });
        }

        // إضافة فلاتر أخرى هنا إذا أردت (مثل التواريخ...)

        $cases = $query->get()->map(function ($case) {
            $totalInvoices = $case->invoices->sum('net_total');
            $totalPaid = $case->receiptVouchers->sum('amount');
            $debt = $totalInvoices - $totalPaid;

            return [
                'case_id' => $case->id,
                'client_name' => $case->client_name,
                'client_phone' => $case->client_phone,
                'total_invoices' => $totalInvoices,
                'total_paid' => $totalPaid,
                'debt' => $debt,
            ];
        });

        return view('livewire.admin.reports.print.debts-print', compact('cases'));
    }
    public function ReportOutstandingBalances()
    {
        // صفحة عرض التقرير (فلاتر + جدول Livewire لاحقًا إن حبيت)
        return view('admin.reports.outstanding-balances');
    }

    public function printOutstandingBalancesReport(Request $request)
    {
        // 1) ابنِ قائمة العملاء من القضايا + السندات العامة
        $clientsFromCases = \App\Models\LegalCase::query()
            ->select('client_name', 'client_phone')
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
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

        $clientsFromGR = \App\Models\GeneralReceiptVoucher::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where('received_from', 'like', "%{$s}%");
            })
            ->select('received_from')
            ->groupBy('received_from')
            ->pluck('received_from')
            ->map(fn($name) => [
                'client_name'  => trim((string)$name),
                'client_phone' => '',
            ]);

        $clientsFromGP = \App\Models\GeneralPaymentVoucher::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->whereRaw('`to` LIKE ?', ["%{$s}%"]);
            })
            ->select('to')
            ->groupBy('to')
            ->pluck('to')
            ->map(fn($name) => [
                'client_name'  => trim((string)$name),
                'client_phone' => '',
            ]);

        $clients = collect()
            ->merge($clientsFromCases)
            ->merge($clientsFromGR)
            ->merge($clientsFromGP)
            ->unique(fn($row) => mb_strtolower($row['client_name']) . '|' . $row['client_phone'])
            ->values();

        // 2) فلاتر التاريخ (اختياري)
        $dateFrom = $request->date_from ? date('Y-m-d', strtotime($request->date_from)) : null;
        $dateTo   = $request->date_to   ? date('Y-m-d', strtotime($request->date_to))   : null;

        // 3) احسب الأرقام لكل عميل
        $rows = $clients->map(function ($c) use ($dateFrom, $dateTo) {
            $name  = $c['client_name'];
            $phone = $c['client_phone'];

            // جميع قضايا هذا العميل (أولوية للهاتف)
            $caseIds = \App\Models\LegalCase::query()
                ->when(!empty($phone), fn($q) => $q->where('client_phone', $phone))
                ->when(empty($phone),  fn($q) => $q->where('client_name',  $name))
                ->pluck('id');

            // سندات قبض القضايا
            $caseReceiptsQ = \App\Models\ReceiptVoucher::query()
                ->when($caseIds->isNotEmpty(), fn($q) => $q->whereIn('legal_case_id', $caseIds));
            if ($dateFrom) $caseReceiptsQ->whereDate('receipt_date', '>=', $dateFrom);
            if ($dateTo)   $caseReceiptsQ->whereDate('receipt_date', '<=', $dateTo);
            $caseReceipts = (float) $caseReceiptsQ->sum('amount');

            // سندات صرف القضايا
            $casePaymentsQ = \App\Models\PaymentVoucher::query()
                ->when($caseIds->isNotEmpty(), fn($q) => $q->whereIn('legal_case_id', $caseIds));
            if ($dateFrom) $casePaymentsQ->whereDate('payment_date', '>=', $dateFrom);
            if ($dateTo)   $casePaymentsQ->whereDate('payment_date', '<=', $dateTo);
            $casePayments = (float) $casePaymentsQ->sum('amount');

            // السندات العامة (قبض)
            $generalReceiptsQ = \App\Models\GeneralReceiptVoucher::where('received_from', 'like', "%{$name}%");
            if ($dateFrom) $generalReceiptsQ->whereDate('receipt_date', '>=', $dateFrom);
            if ($dateTo)   $generalReceiptsQ->whereDate('receipt_date', '<=', $dateTo);
            $generalReceipts = (float) $generalReceiptsQ->sum('amount');

            // السندات العامة (صرف) – عمود `to` محجوز
            $generalPaymentsQ = \App\Models\GeneralPaymentVoucher::whereRaw('`to` LIKE ?', ["%{$name}%"]);
            if ($dateFrom) $generalPaymentsQ->whereDate('payment_date', '>=', $dateFrom);
            if ($dateTo)   $generalPaymentsQ->whereDate('payment_date', '<=', $dateTo);
            $generalPayments = (float) $generalPaymentsQ->sum('amount');

            $totalReceived = $caseReceipts + $generalReceipts;
            $totalPaid     = $casePayments + $generalPayments;
            $balance       = $totalReceived - $totalPaid;

            return [
                'client_name'     => $name,
                'client_phone'    => $phone,
                'cases_count'     => $caseIds->count(),
                'total_received'  => $totalReceived,
                'total_paid'      => $totalPaid,
                'balance'         => $balance,
            ];
        });

        // 4) فلترة النتائج الفارغة (اختياري)
        $rows = $rows->filter(fn($r) => $r['total_received'] > 0 || $r['total_paid'] > 0);

        // 5) فرز حسب طلب الزر (اختياري)
        $sortField = $request->get('sortField', 'client_name');
        $sortDir   = strtolower($request->get('sortDirection', 'asc')) === 'desc' ? 'desc' : 'asc';
        $rows = $rows->sortBy($sortField, SORT_REGULAR, $sortDir === 'desc')->values();

        // 6) عرض صفحة الطباعة
        return view('livewire.admin.reports.print.balances-print', [
            'clients'      => $rows,
            'date_from'    => $dateFrom,
            'date_to'      => $dateTo,
            'generated_at' => now(),
        ]);
    }

    public function ReportCaseProfits()
    {
        // صفحة العرض (Livewire)
        return view('admin.reports.case-profits');
    }

    public function printCaseProfitsReport(Request $request)
    {
        $search    = $request->get('search');
        $dateFrom  = $request->get('date_from') ? date('Y-m-d', strtotime($request->date_from)) : null;
        $dateTo    = $request->get('date_to')   ? date('Y-m-d', strtotime($request->date_to))   : null;

        $cases = LegalCase::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('case_number', 'like', "%{$search}%")
                        ->orWhere('case_name', 'like', "%{$search}%")
                        ->orWhere('client_name', 'like', "%{$search}%")
                        ->orWhere('court_name', 'like', "%{$search}%");
                });
            })
            ->get()
            ->map(function ($case) use ($dateFrom, $dateTo) {
                // إجمالي المقبوض (سندات قبض القضية)
                $rv = ReceiptVoucher::where('legal_case_id', $case->id);
                if ($dateFrom) $rv->whereDate('receipt_date', '>=', $dateFrom);
                if ($dateTo)   $rv->whereDate('receipt_date', '<=', $dateTo);
                $totalReceived = (float) $rv->sum('amount');

                // إجمالي المصروف (سندات صرف القضية)
                $pv = PaymentVoucher::where('legal_case_id', $case->id);
                if ($dateFrom) $pv->whereDate('payment_date', '>=', $dateFrom);
                if ($dateTo)   $pv->whereDate('payment_date', '<=', $dateTo);
                $totalPaid = (float) $pv->sum('amount');

                $profit = $totalReceived - $totalPaid;

                return [
                    'case_number'    => $case->case_number,
                    'case_name'      => $case->case_name,
                    'client_name'    => $case->client_name,
                    'court_name'     => $case->court_name,
                    'total_received' => $totalReceived,
                    'total_paid'     => $totalPaid,
                    'profit'         => $profit,
                ];
            })
            ->values();

        // فرز اختياري من رابط الطباعة
        $sortField = $request->get('sortField', 'case_number');
        $sortDir   = strtolower($request->get('sortDirection', 'asc')) === 'desc' ? 'desc' : 'asc';
        $cases = $cases->sortBy($sortField, SORT_REGULAR, $sortDir === 'desc')->values();

        return view('livewire.admin.reports.print.case-profits-print', [
            'rows'         => $cases,
            'date_from'    => $dateFrom,
            'date_to'      => $dateTo,
            'generated_at' => now(),
        ]);
    }
}
