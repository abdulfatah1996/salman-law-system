<div class="card card-height-100">
    <div class="card-header align-items-center d-flex">
        <h4 class="card-title mb-0 flex-grow-1">العملاء المميزون</h4>
        {{-- <div class="flex-shrink-0">
            <button type="button" class="btn btn-soft-primary btn-sm">
                Export Report
            </button>
        </div> --}}
    </div>

    <div class="card-body">

        <div class="row align-items-center">
            <div class="col-6">
                <h6 class="text-muted text-uppercase fw-semibold text-truncate fs-12 mb-3">
                    إجمالي العملاء المميزون (الشهر)
                </h6>
                <h4 class="mb-0">{{ number_format($uniqueThis) }}</h4>
                @php
                    $isUp = ($uniqueChange ?? 0) >= 0;
                    $badge = $isUp ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    $icon = $isUp ? 'ri-arrow-up-line' : 'ri-arrow-down-line';
                @endphp
                <p class="mb-0 mt-2 text-muted">
                    <span class="badge {{ $badge }} mb-0">
                        <i class="{{ $icon }} align-middle"></i>
                        {{ number_format(abs($uniqueChange), 2) }} %
                    </span>
                    مقارنةً بالشهر الماضي
                </p>
            </div><!-- end col -->
            <div class="col-6">
                <div class="text-center">
                    <img src="assets/images/illustrator-1.png" class="img-fluid" alt="">
                </div>
            </div><!-- end col -->
        </div><!-- end row -->

        <div class="mt-3 pt-2">
            <div class="progress progress-lg rounded-pill">
                @foreach ($bars as $bar)
                    <div class="progress-bar {{ $bar['color'] }}" role="progressbar"
                        style="width: {{ number_format($bar['width'], 2, '.', '') }}%"
                        aria-valuenow="{{ number_format($bar['width'], 2, '.', '') }}" aria-valuemin="0"
                        aria-valuemax="100"></div>
                @endforeach
            </div>
        </div><!-- end -->

        <div class="mt-3 pt-2">
            @foreach ($topList as $item)
                <div class="d-flex mb-2">
                    <div class="flex-grow-1">
                        <p class="text-truncate text-muted fs-14 mb-0">
                            <i class="mdi mdi-circle align-middle {{ $item['color'] }} me-2"></i>
                            {{ $item['label'] }}
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <p class="mb-0">{{ number_format($item['percent'], 2) }}%</p>
                    </div>
                </div>
            @endforeach
            @if (empty($topList))
                <div class="text-muted text-center">لا توجد بيانات هذا الشهر.</div>
            @endif
        </div><!-- end -->

        <div class="mt-2 text-center">
            @php
                $routeCases = \Illuminate\Support\Facades\Route::has('admin.cases.index')
                    ? route('admin.cases.index')
                    : 'javascript:void(0);';
            @endphp
            <a href="{{ $routeCases }}" class="text-muted text-decoration-underline">عرض الجميع</a>
        </div>

    </div><!-- end card body -->
</div><!-- end card -->
