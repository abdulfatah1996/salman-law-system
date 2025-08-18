<div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="card-title mb-1"><i class="las la-clock"></i> جدول الجلسات</h5>
            <p class="card-text mb-0 text-muted">يمكنك البحث عن القضايا وعرض جلساتها.</p>
        </div>

        <div>
            {{-- <livewire:admin.case-sessions.add-session-modal :caseId="$selectedCaseId" /> --}}
        </div>
    </div>

    <div class="card-body">
        <!-- البحث عن قضية -->
        <div class="mb-4 position-relative">
            <label class="form-label fw-bold">
                <i class="ri-search-line me-1"></i> ابحث عن القضية (بالرقم أو الاسم):
            </label>
            <input type="text" wire:model.live="search" class="form-control shadow-sm rounded-3"
                placeholder="اكتب رقم أو اسم القضية...">

            @if (!empty($search) && count($filteredCases))
                <ul class="list-group position-absolute w-100 z-3 shadow"
                    style="top: 100%; max-height: 200px; overflow-y: auto;">
                    @foreach ($filteredCases as $case)
                        <li class="list-group-item list-group-item-action" wire:click="selectCase({{ $case->id }})"
                            style="cursor: pointer;" wire:key="case-{{ $case->id }}">
                            <i class="ri-folder-line me-1"></i>
                            رقم: <strong>{{ $case->case_number }}</strong> - {{ $case->case_name }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- تفاصيل القضية المختارة -->
        @if ($selectedCase)
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">
                            <i class="ri-folder-info-line me-1"></i> تفاصيل القضية
                        </h6>

                        <!-- زر إضافة جلسة جديدة -->
                        <livewire:admin.case-sessions.create-session-modal :case="$selectedCase" :key="'create-' . $selectedCase->id" />
                    </div>

                    <ul class="list-unstyled mb-0 small text-muted">
                        <li><strong>رقم القضية:</strong> {{ $selectedCase->case_number }}</li>
                        <li><strong>اسم القضية:</strong> {{ $selectedCase->case_name }}</li>
                        <li><strong>المحكمة:</strong> {{ $selectedCase->court_name }}</li>
                        <li><strong>اسم العميل:</strong> {{ $selectedCase->client_name }}</li>
                    </ul>
                </div>
            </div>
        @endif

        <!-- عرض الجلسات -->
        @if ($selectedCaseId)
            @if ($sessions->isEmpty())
                <div class="alert alert-warning">لا توجد جلسات لهذه القضية.</div>
            @else
                <div class="row gy-3">
                    @foreach ($sessions as $session)
                        <div class="col-md-6" wire:key="session-{{ $session->id }}">
                            <div
                                class="card shadow-lg border-secondary border-4 {{ $session->isPast() ? 'border-danger' : 'border-success' }} border-top-0 border-bottom-0 border-end-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="card-title mb-0">
                                            <i class="ri-calendar-line me-1"></i>
                                            {{ $session->session_date->format('Y-m-d') }}
                                        </h5>
                                        <span
                                            class="badge {{ $session->isUpcoming() ? 'bg-success' : 'bg-secondary' }} text-white">
                                            {{ $session->isUpcoming() ? 'قادمة' : 'منتهية' }}
                                        </span>
                                    </div>

                                    <ul class="list-unstyled small text-muted mb-3">
                                        <li>
                                            <i class="ri-map-pin-line me-1"></i>
                                            <strong>الموقع:</strong> {{ $session->location }}
                                        </li>
                                        <li>
                                            <i class="ri-time-line me-1"></i>
                                            <strong>الوقت:</strong> {{ $session->formatted_time }}
                                        </li>
                                        <li>
                                            <i class="ri-sticky-note-line me-1"></i>
                                            <strong>ملاحظات:</strong> {{ $session->notes ?: '-' }}
                                        </li>
                                    </ul>

                                    <div class="d-flex justify-content-end gap-2">
                                        <livewire:admin.case-sessions.edit-session-modal :session="$session"
                                            :key="'edit-' . $session->id" />
                                        <livewire:admin.case-sessions.delete-session-modal :sessionId="$session->id"
                                            :key="'delete-' . $session->id" />
                                    </div>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        @endif

    </div>
</div>
