<div>
    <div class="row mb-3">
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="اسم العميل" wire:model.live="clientName">
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="اسم المحكمة" wire:model.live="court">
        </div>
        <div class="col-md-3">
            <select class="form-select" wire:model.live="status">
                <option value="">كل الحالات</option>
                <option value="open">مفتوحة</option>
                <option value="closed">مغلقة</option>
                <option value="suspended">معلقة</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" wire:model.live="sessionDate">
        </div>
    </div>

    <table class="table text-center">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">رقم القضية</th>
                <th scope="col">اسم القضية</th>
                <th scope="col">العميل</th>
                <th scope="col">المحكمة</th>
                <th scope="col">تاريخ الجلسة</th>
                <th scope="col">وقت الجلسة</th>
                <th scope="col">الحالة</th>
                <th scope="col">الخيارات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cases as $index => $case)
                <tr wire:key="case-{{ $case->id }}">
                    <th scope="row">{{ $cases->firstItem() + $index }}</th>
                    <td><a href="#" class="fw-semibold">{{ $case->case_number }}</a></td>
                    <td>{{ $case->case_name }}</td>
                    <td>{{ $case->client_name }}</td>
                    <td>{{ $case->court_name }}</td>
                    <td>{{ $case->first_session?->format('Y-m-d') ?? '-' }}</td>
                    <td>{{ $case->session_time?->format('H:i') ?? '-' }}</td>
                    <td>
                        @php
                            $badge = match ($case->case_status) {
                                'open' => 'success',
                                'closed' => 'danger',
                                'suspended' => 'warning',
                                default => 'light',
                            };
                            $label = match ($case->case_status) {
                                'open' => 'مفتوحة',
                                'closed' => 'مغلقة',
                                'suspended' => 'معلقة',
                                default => 'غير معروفة',
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ $label }}</span>
                    </td>
                    <td>
                        <!-- زر العرض -->
                        {{-- <button type="button"
                            class="btn btn-sm btn-outline-info btn-icon waves-effect waves-light me-1" title="عرض">
                            <i class="ri-eye-line"></i>
                        </button> --}}
                        <div class="d-flex align-items-center">
                            <!-- زر التعديل -->
                            <a href="{{ route('admin.cases.edit', $case->id) }}"
                                class="btn btn-sm btn-outline-warning btn-icon waves-effect waves-light me-1"
                                title="تعديل">
                                <i class="ri-edit-line"></i>
                            </a>
                        </div>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">لا توجد قضايا حالياً.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3 mx-2">
        {{ $cases->links() }}
    </div>
</div>
