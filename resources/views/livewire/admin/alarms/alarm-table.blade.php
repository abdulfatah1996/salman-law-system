<div>
    <!-- البحث -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="ابحث عن عنوان التنبيه أو الوصف..."
                wire:model.live="search">
        </div>
    </div>

    <!-- الجدول -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>الوصف</th>
                    <th>تاريخ التنفيذ</th>
                    <th>الحالة</th>
                    <th>الخيارات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alarms as $index => $alarm)
                    <tr wire:key="alarm-{{ $alarm->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $alarm->title }}</td>
                        <td class="text-muted small">{{ Str::limit($alarm->description, 50) }}</td>
                        <td>
                            <i class="ri-calendar-line me-1"></i>
                            {{ \Carbon\Carbon::parse($alarm->due_date)->format('Y-m-d') }}
                        </td>
                        <td>
                            @if ($alarm->is_done)
                                <span
                                    class="d-inline-flex align-items-center gap-1 px-3 py-1 badge rounded-pill bg-success-subtle text-success shadow-sm fw-semibold">
                                    <i class="la la-check-circle fs-14"></i> مكتملة
                                </span>
                            @else
                                <span
                                    class="d-inline-flex align-items-center gap-1 px-3 py-1 badge rounded-pill bg-warning-subtle text-warning shadow-sm fw-semibold">
                                    <i class="la la-clock fs-14"></i> معلقة
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <livewire:admin.alarms.edit-alarm-modal :alarmId="$alarm->id"
                                    wire:key="edit-alarm-{{ $alarm }}" />
                                <livewire:admin.alarms.delete-alarm-modal :alarm="$alarm"
                                    wire:key="delete-alarm-{{ $alarm->id }}" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">لا توجد مهام مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- روابط الترقيم -->
    <div class="mt-3">
        {{ $alarms->links() }}
    </div>
</div>
