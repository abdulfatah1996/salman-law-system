<div>
    <div class="row mb-4 align-items-center">
        {{-- أزرار التصدير والطباعة --}}
        <div class="col-auto">
            <button class="btn btn-success d-flex align-items-center gap-2" wire:click="exportExcel" title="تصدير إكسل">
                <i class="las la-file-excel fs-4"></i>
                <span class="d-none d-md-inline">تصدير إكسل</span>
            </button>
        </div>

        <div class="col-auto">
            <button type="button" class="btn btn-primary"
                onclick="window.open('{{ route('admin.reports.general.payment.vouchers.print', [
                    'search' => $search,
                    'filterDateFrom' => $filterDateFrom,
                    'filterDateTo' => $filterDateTo,
                ]) }}', '_blank')">
                <i class="las la-print fs-4"></i> طباعة
            </button>
        </div>

        <div class="col"></div>

        {{-- اختيار عدد الصفوف --}}
        <div class="col-md-2">
            <label class="form-label fw-bold">عدد الصفوف</label>
            <select class="form-select" wire:model.live="perPage">
                <option value="10">10 صفوف</option>
                <option value="15">15 صف</option>
                <option value="25">25 صف</option>
                <option value="50">50 صف</option>
                <option value="100">100 صف</option>
            </select>
        </div>
    </div>

    {{-- الفلاتر --}}
    <div class="row g-3 align-items-center mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">بحث عام</label>
            <input type="text" class="form-control" placeholder="ابحث برقم السند أو الوصف أو الجهة المستفيدة"
                wire:model.live="search" />
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">من تاريخ</label>
            <input type="date" class="form-control" wire:model.live="filterDateFrom" />
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">إلى تاريخ</label>
            <input type="date" class="form-control" wire:model.live="filterDateTo" />
        </div>
    </div>

    {{-- جدول البيانات --}}
    <table class="table">
        <thead>
            <tr>
                <th wire:click="sortBy('payment_number')" style="cursor:pointer;">
                    رقم السند
                    @if ($sortField == 'payment_number')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('payment_date')" style="cursor:pointer;">
                    تاريخ السند
                    @if ($sortField == 'payment_date')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('to')" style="cursor:pointer;">
                    الجهة المستفيدة
                    @if ($sortField == 'to')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('amount')" style="cursor:pointer;">
                    المبلغ
                    @if ($sortField == 'amount')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th>طريقة الدفع</th>
                <th>اسم البنك</th>
                <th>رقم الشيك</th>
                <th>الوصف</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_number }}</td>
                    <td>{{ $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '' }}</td>
                    <td>{{ $payment->to }}</td>
                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td>{{ $payment->bank_name }}</td>
                    <td>{{ $payment->cheque_number }}</td>
                    <td>{{ $payment->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">لا توجد بيانات لعرضها</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- روابط التصفح --}}
    <div>
        {{ $payments->links() }}
    </div>
</div>
