<div>
    <div class="row mb-4 align-items-center">
        <div class="col-auto">
            <button class="btn btn-success d-flex align-items-center gap-2" wire:click="exportExcel">
                <i class="las la-file-excel fs-4"></i>
                <span class="d-none d-md-inline">تصدير إكسل</span>
            </button>
        </div>

        <div class="col-auto">
            <button type="button" class="btn btn-primary"
                onclick="window.open('{{ route('admin.reports.case.profits.print', [
                    'search'        => $search,
                    'date_from'     => $filterDateFrom,
                    'date_to'       => $filterDateTo,
                    'sortField'     => $sortField,
                    'sortDirection' => $sortDirection,
                ]) }}', '_blank')">
                <i class="las la-print fs-4"></i> طباعة
            </button>
        </div>

        <div class="col"></div>

        <div class="col-md-2">
            <label class="form-label fw-bold">عدد الصفوف</label>
            <select class="form-select" wire:model.live="perPage">
                <option value="10">10 صفوف</option>
                <option value="15">15 صف</option>
                <option value="25">25 صف</option>
                <option value="50">50 صف</option>
                <option value="100">100 صف</option>
                <option value="all" disabled>الكل (لاحقًا)</option>
            </select>
        </div>
    </div>

    <div class="row g-3 align-items-center mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">بحث عام</label>
            <input type="text" class="form-control" placeholder="ابحث برقم/اسم القضية أو اسم العميل أو المحكمة"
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

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th wire:click="sortBy('case_number')" style="cursor:pointer;">
                        رقم القضية {!! $sortField==='case_number' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                    <th wire:click="sortBy('case_name')" style="cursor:pointer;">
                        اسم القضية {!! $sortField==='case_name' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                    <th wire:click="sortBy('client_name')" style="cursor:pointer;">
                        اسم العميل {!! $sortField==='client_name' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                    <th wire:click="sortBy('court_name')" style="cursor:pointer;">
                        المحكمة {!! $sortField==='court_name' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                    <th wire:click="sortBy('total_received')" style="cursor:pointer;">
                        إجمالي المقبوض {!! $sortField==='total_received' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                    <th wire:click="sortBy('total_paid')" style="cursor:pointer;">
                        إجمالي المصروف {!! $sortField==='total_paid' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                    <th wire:click="sortBy('profit')" style="cursor:pointer;">
                        الربح {!! $sortField==='profit' ? ($sortDirection==='asc'?'&uarr;':'&darr;') : '' !!}
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $case)
                    <tr>
                        <td>{{ $case->case_number }}</td>
                        <td>{{ $case->case_name }}</td>
                        <td>{{ $case->client_name }}</td>
                        <td>{{ $case->court_name }}</td>
                        <td>{{ number_format($case->total_received, 2) }}</td>
                        <td>{{ number_format($case->total_paid, 2) }}</td>
                        <td class="{{ $case->profit >= 0 ? 'text-success' : 'text-danger' }}">
                            <strong>{{ number_format($case->profit, 2) }}</strong>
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

    <div>
        {{ $rows->links() }}
    </div>
</div>
