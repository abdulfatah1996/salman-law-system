<div>
    <!-- الشريط العلوي: تصدير/طباعة + عدد الصفوف -->
    <div class="row mb-4 align-items-center">
        <!-- تصدير إكسل -->
        <div class="col-auto">
            <button class="btn btn-success d-flex align-items-center gap-2" wire:click="exportExcel" title="تصدير إكسل">
                <i class="las la-file-excel fs-4"></i>
                <span class="d-none d-md-inline">تصدير إكسل</span>
            </button>
        </div>

        <!-- طباعة -->
        <div class="col-auto">
            <button type="button" class="btn btn-primary"
                onclick="window.open('{{ route('admin.reports.debts.print', [
                    'search' => $search,
                    'perPage' => $perPage,
                ]) }}', '_blank')">
                <i class="las la-print fs-4"></i>
                <span class="d-none d-md-inline">طباعة</span>
            </button>
        </div>

        <!-- فراغ -->
        <div class="col"></div>

        <!-- عدد الصفوف -->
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

    <!-- صف الفلاتر -->
    <div class="row g-3 align-items-center mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">بحث عام</label>
            <input type="text" class="form-control" placeholder="ابحث بالاسم أو الهاتف" wire:model.live="search" />
        </div>
        <!-- (لا توجد فلاتر إضافية هنا عمداً حسب مكوّنك الحالي) -->
    </div>

    <!-- جدول البيانات -->
    <div class="table-responsive shadow-sm">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم العميل</th>
                    <th>الهاتف</th>
                    <th>إجمالي الفواتير</th>
                    <th>إجمالي سندات القبض</th>
                    <th>إجمالي سندات الصرف</th>
                    <th>الرصيد النهائي</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cases as $case)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $case->client_name }}</td>
                        <td>{{ $case->client_phone }}</td>
                        <td class="text-end">{{ number_format($case->totalInvoices, 2) }}</td>
                        <td class="text-end">{{ number_format($case->totalReceiptVouchers, 2) }}</td>
                        <td class="text-end">{{ number_format($case->totalPaymentVouchers, 2) }}</td>
                        <td class="text-end fw-bold {{ $case->finalBalance >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($case->finalBalance, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">لا توجد بيانات لعرضها</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- روابط التصفح -->
    <div class="mt-3">
        {{ $cases->links() }}
    </div>
</div>
