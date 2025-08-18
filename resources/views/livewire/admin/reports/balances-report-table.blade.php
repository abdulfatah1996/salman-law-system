<div>
    <!-- الشريط العلوي: تصدير/طباعة + عدد الصفوف -->
    <div class="row mb-4 align-items-center">
        {{-- تصدير إكسل --}}
        <div class="col-auto">
            <button class="btn btn-success d-flex align-items-center gap-2"
                    wire:click="exportExcel" title="تصدير إكسل">
                <i class="las la-file-excel fs-4"></i>
                <span class="d-none d-md-inline">تصدير إكسل</span>
            </button>
        </div>

        {{-- طباعة --}}
        <div class="col-auto">
            <button type="button" class="btn btn-primary"
                onclick="window.open('{{ route('admin.reports.balances.print', [
                    'search'        => $search,
                    'date_from'     => $filterDateFrom ?? null,
                    'date_to'       => $filterDateTo ?? null,
                    'sortField'     => $sortField ?? null,
                    'sortDirection' => $sortDirection ?? null,
                ]) }}', '_blank')">
                <i class="las la-print fs-4"></i> طباعة
            </button>
        </div>

        <div class="col"></div>

        {{-- عدد الصفوف --}}
        <div class="col-md-2">
            <label class="form-label fw-bold">عدد الصفوف</label>
            <select class="form-select" wire:model.live="perPage">
                <option value="10">10 صفوف</option>
                <option value="15">15 صف</option>
                <option value="25">25 صف</option>
                <option value="50">50 صف</option>
                <option value="100">100 صف</option>
                <option value="all">الكل</option>
            </select>
        </div>
    </div>

    {{-- الفلاتر --}}
    <div class="row g-3 align-items-center mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">بحث عام</label>
            <input type="text" class="form-control"
                   placeholder="ابحث بالاسم أو الهاتف"
                   wire:model.live="search" />
        </div>

        <div class="col-md-2">
            <label class="form-label fw-bold">من تاريخ</label>
            <input type="date" class="form-control" wire:model.live="filterDateFrom" />
        </div>

        <div class="col-md-2">
            <label class="form-label fw-bold">إلى تاريخ</label>
            <input type="date" class="form-control" wire:model.live="filterDateTo" />
        </div>
    </div>

    {{-- الجدول --}}
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>#</th>

                    <th wire:click="sortBy('client_name')" style="cursor:pointer;">
                        اسم العميل
                        @if (($sortField ?? null) === 'client_name')
                            {!! (($sortDirection ?? 'asc') === 'asc') ? '&uarr;' : '&darr;' !!}
                        @endif
                    </th>

                    <th wire:click="sortBy('client_phone')" style="cursor:pointer;">
                        الهاتف
                        @if (($sortField ?? null) === 'client_phone')
                            {!! (($sortDirection ?? 'asc') === 'asc') ? '&uarr;' : '&darr;' !!}
                        @endif
                    </th>

                    <th wire:click="sortBy('cases_count')" style="cursor:pointer;">
                        عدد القضايا
                        @if (($sortField ?? null) === 'cases_count')
                            {!! (($sortDirection ?? 'asc') === 'asc') ? '&uarr;' : '&darr;' !!}
                        @endif
                    </th>

                    <th wire:click="sortBy('total_received')" style="cursor:pointer;">
                        إجمالي المقبوض
                        @if (($sortField ?? null) === 'total_received')
                            {!! (($sortDirection ?? 'asc') === 'asc') ? '&uarr;' : '&darr;' !!}
                        @endif
                    </th>

                    <th wire:click="sortBy('total_paid')" style="cursor:pointer;">
                        إجمالي المصروف
                        @if (($sortField ?? null) === 'total_paid')
                            {!! (($sortDirection ?? 'asc') === 'asc') ? '&uarr;' : '&darr;' !!}
                        @endif
                    </th>

                    <th wire:click="sortBy('balance')" style="cursor:pointer;">
                        الرصيد
                        @if (($sortField ?? null) === 'balance')
                            {!! (($sortDirection ?? 'asc') === 'asc') ? '&uarr;' : '&darr;' !!}
                        @endif
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rows as $index => $row)
                    <tr>
                        <td>{{ $rows->firstItem() + $index }}</td>
                        <td>{{ $row['client_name'] }}</td>
                        <td>{{ $row['client_phone'] ?: '-' }}</td>
                        <td>
                            <span class="badge bg-secondary-subtle text-dark">
                                {{ $row['cases_count'] }}
                            </span>
                        </td>
                        <td>{{ number_format($row['total_received'], 2) }}</td>
                        <td>{{ number_format($row['total_paid'], 2) }}</td>
                        <td class="{{ $row['balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                            <strong>{{ number_format($row['balance'], 2) }}</strong>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">لا توجد بيانات مطابقة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- الترقيم --}}
    <div>
        {{ $rows->links() }}
    </div>
</div>
