<!-- قائمة التنبيهات المنسدلة -->
<div class="dropdown topbar-head-dropdown ms-1 header-item" wire:poll.60s>
    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
        id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside"
        aria-haspopup="true" aria-expanded="false">
        <i class='bx bx-bell fs-22'></i>
        @if(count($alarms) > 0)
            <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">
                {{ count($alarms) }}
            </span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
        aria-labelledby="page-header-notifications-dropdown">
        <div class="dropdown-head bg-primary bg-pattern rounded-top">
            <div class="p-3">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="m-0 fs-16 fw-semibold text-white">التنبيهات</h6>
                    </div>
                    <div class="col-auto">
                        <span class="badge bg-light-subtle text-body fs-13">
                            {{ count($alarms) }} جديدة
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-2 px-2" data-simplebar style="max-height: 300px;">
            @forelse ($alarms as $alarm)
                <div class="text-reset notification-item d-block dropdown-item position-relative">
                    <div class="d-flex">
                        <div class="avatar-xs me-3 flex-shrink-0">
                            <span class="avatar-title bg-{{ $alarm->type }}-subtle text-{{ $alarm->type }} rounded-circle fs-16">
                                <i class="bx {{ $alarm->icon }}"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mt-0 mb-2 lh-base">{{ $alarm->text }}</h6>
                            <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                <span><i class="mdi mdi-clock-outline"></i> {{ $alarm->timeText }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="dropdown-item text-center text-muted small">لا يوجد تنبيهات حاليًا</div>
            @endforelse
        </div>

        <div class="p-2 border-top text-center">
            <a href="{{ route('admin.alarms.index') }}" class="btn btn-sm btn-soft-success">عرض كل المهام</a>
        </div>
    </div>
</div>
