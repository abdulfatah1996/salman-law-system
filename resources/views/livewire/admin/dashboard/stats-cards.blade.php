<div class="row">
    {{-- قضايا هذا الشهر (مقارنة بالشهر الماضي) --}}
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                            قضايا هذا الشهر
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        @php $up = ($changeCases ?? 0) >= 0; @endphp
                        <h5 class="{{ $up ? 'text-success' : 'text-danger' }} fs-14 mb-0">
                            <i
                                class="{{ $up ? 'ri-arrow-right-up-line' : 'ri-arrow-right-down-line' }} fs-13 align-middle"></i>
                            {{ number_format(abs($changeCases ?? 0), 2) }} %
                        </h5>
                    </div>
                </div>

                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-1">
                            {{-- لا تستخدم class="counter-value" حتى ما يصفرها سكربت القالب --}}
                            <span>{{ number_format($thisMonthCases ?? 0) }}</span>
                        </h4>
                        <small class="text-muted">الشهر الماضي: {{ number_format($lastMonthCases ?? 0) }}</small>
                        @php
                            $routeCases = \Illuminate\Support\Facades\Route::has('admin.cases.index')
                                ? route('admin.cases.index')
                                : '#';
                        @endphp
                        <div class="mt-2">
                            <a href="{{ $routeCases }}" class="text-decoration-underline">عرض كل القضايا</a>
                        </div>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded fs-3">
                            <i class="bx bx-folder-open text-primary"></i>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
    {{-- صافي التدفق (الشهر) --}}
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">صافي التدفق (الشهر)</p>
                    </div>
                    <div class="flex-shrink-0">
                        @php $up = ($changeNet ?? 0) >= 0; @endphp
                        <h5 class="{{ $up ? 'text-success' : 'text-danger' }} fs-14 mb-0">
                            <i
                                class="{{ $up ? 'ri-arrow-right-up-line' : 'ri-arrow-right-down-line' }} fs-13 align-middle"></i>
                            {{ number_format(abs($changeNet ?? 0), 2) }} %
                        </h5>
                    </div>
                </div>

                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-1">
                            {{-- بدون counter-value حتى ما يصفرها سكربت القالب --}}
                            <span>{{ number_format($netThisMonth ?? 0, 2) }}</span>
                        </h4>
                        <small class="text-muted">
                            الشهر الماضي: {{ number_format($netLastMonth ?? 0, 2) }}
                        </small>
                        @php
                            $routeBalances = \Illuminate\Support\Facades\Route::has('admin.reports.balances')
                                ? route('admin.reports.balances')
                                : '#';
                        @endphp
                        <div class="mt-2">
                            <a href="{{ $routeBalances }}" class="text-decoration-underline">عرض التقارير المالية</a>
                        </div>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="bx bx-line-chart text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- جلسات هذا الأسبوع --}}
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">جلسات هذا الأسبوع</p>
                    </div>
                    <div class="flex-shrink-0">
                        @php $up = ($changeSessions ?? 0) >= 0; @endphp
                        <h5 class="{{ $up ? 'text-success' : 'text-danger' }} fs-14 mb-0">
                            <i
                                class="{{ $up ? 'ri-arrow-right-up-line' : 'ri-arrow-right-down-line' }} fs-13 align-middle"></i>
                            {{ number_format(abs($changeSessions ?? 0), 2) }} %
                        </h5>
                    </div>
                </div>

                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-1">
                            <span>{{ $sessionsThisWeek ?? 0 }}</span>
                        </h4>
                        <small class="text-muted">الأسبوع الماضي: {{ $sessionsLastWeek ?? 0 }}</small>
                        @php
                            $routeCases = \Illuminate\Support\Facades\Route::has('admin.cases.index')
                                ? route('admin.cases.index')
                                : '#';
                        @endphp
                        <div class="mt-2">
                            <a href="{{ $routeCases }}" class="text-decoration-underline">عرض القضايا</a>
                        </div>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded fs-3">
                            <i class="ri-calendar-event-line text-primary"></i>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
