<div>
    <table class="table table-striped text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>رقم القضية</th>
                <th>اسم القضية</th>
                <th>العميل</th>
                <th>المحكمة</th>
                <th>الحالة</th>
                <th>تاريخ الجلسة</th>
                <th>الخيارات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cases as $index => $case)
                <tr wire:key="case-{{ $case->id }}">
                    <td>{{ $cases->firstItem() + $index }}</td>
                    <td>{{ $case->case_number }}</td>
                    <td>{{ $case->case_name }}</td>
                    <td>{{ $case->client_name }}</td>
                    <td>{{ $case->court_name }}</td>
                    <td>
                        <span
                            class="badge bg-{{ $case->case_status == 'open' ? 'success' : ($case->case_status == 'closed' ? 'danger' : 'warning') }}">
                            {{ $case->case_status_label }}
                        </span>
                    </td>
                    <td>{{ $case->first_session?->format('Y-m-d') ?? '-' }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <!-- زر إلغاء الأرشفة -->
                            <button wire:click="unarchiveCase({{ $case->id }})" class="btn btn-sm btn-outline-success"
                                title="إلغاء الأرشفة" wire:loading.attr="disabled" wire:key="unarchive-case-{{ $case->id }}">
                                <i class="ri-arrow-go-back-line"></i>
                            </button>
                            <!-- زر الحذف -->
                            <livewire:admin.legal-cases.delete-case-modal :caseId="$case->id"
                                wire:key="delete-case-{{ $case->id }}" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">لا توجد قضايا مؤرشفة.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $cases->links() }}
    </div>

</div>
