<div>
    <div class="row mb-4 align-items-center">
        {{-- أزرار الطباعة والتصدير --}}
        <div class="col-auto">
            <button class="btn btn-success d-flex align-items-center gap-2" wire:click="exportExcel" title="تصدير إكسل">
                <i class="las la-file-excel fs-4"></i>
                <span class="d-none d-md-inline">تصدير إكسل</span>
            </button>
        </div>

        <div class="col-auto">
            <button type="button" class="btn btn-primary"
                onclick="window.open('{{ route('admin.reports.cases.print', [
                    'search' => $search,
                    'filterStatus' => $filterStatus,
                    'filterCourt' => $filterCourt,
                    'filterDateFrom' => $filterDateFrom,
                    'filterDateTo' => $filterDateTo,
                ]) }}', '_blank')">
                <i class="las la-print fs-4"></i> طباعة
            </button>

        </div>

        {{-- فراغ بين الأزرار والفلاتر --}}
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

        <div class="col-md-3">
            <label class="form-label fw-bold">بحث عام</label>
            <input type="text" class="form-control" placeholder="ابحث برقم القضية أو الاسم أو المحكمة"
                wire:model.live="search" />
        </div>

        <div class="col-md-2">
            <label class="form-label fw-bold">حالة القضية</label>
            <select class="form-select" wire:model.live="filterStatus">
                <option value="">كل الحالات</option>
                <option value="open">مفتوحة</option>
                <option value="closed">مغلقة</option>
                <option value="suspended">معلقة</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">المحكمة</label>
            <select class="form-select" wire:model.live="filterCourt">
                <option value="">كل المحاكم</option>
                @foreach ($courts as $court)
                    <option value="{{ $court }}">{{ $court }}</option>
                @endforeach
            </select>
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

    {{-- جدول البيانات --}}
    <table class="table">
        <thead>
            <tr>
                <th wire:click="sortBy('case_number')" style="cursor:pointer;">
                    رقم القضية
                    @if ($sortField == 'case_number')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('case_name')" style="cursor:pointer;">
                    اسم القضية
                    @if ($sortField == 'case_name')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('court_name')" style="cursor:pointer;">
                    المحكمة
                    @if ($sortField == 'court_name')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('case_status')" style="cursor:pointer;">
                    الحالة
                    @if ($sortField == 'case_status')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
                <th wire:click="sortBy('created_at')" style="cursor:pointer;">
                    تاريخ التسجيل
                    @if ($sortField == 'created_at')
                        @if ($sortDirection == 'asc')
                            &uarr;
                        @else
                            &darr;
                        @endif
                    @endif
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cases as $case)
                <tr>
                    <td>{{ $case->case_number }}</td>
                    <td>{{ $case->case_name }}</td>
                    <td>{{ $case->court_name }}</td>
                    <td>{{ $case->case_status_label }}</td>
                    <td>{{ $case->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">لا توجد بيانات لعرضها</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
