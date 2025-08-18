<div>
    <!-- زر فتح المودال -->
    <button type="button" class="btn btn-sm btn-primary" wire:click="openModal">
        <i class="ri-add-line me-1"></i> إضافة جلسة جديدة
    </button>

    <!-- المودال -->
    @if ($show)
        <div class="modal fade show bg-transparent" tabindex="-1" style="display: block;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-0 border-0 shadow-lg overflow-hidden">

                    <!-- Header -->
                    <div class="modal-header border-bottom border-1 border-primary py-3 px-4 bg-primary text-white">
                        <div class="d-flex align-items-center">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm"
                                style="width: 42px; height: 42px;">
                                <i class="ri-calendar-line fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-white">إضافة جلسة جديدة</h5>
                                <small class="d-block mt-1 text-light">
                                    <i class="ri-scales-line me-1"></i>
                                    للقضية: <strong>{{ $case['case_number'] }}</strong> - {{ $case['case_name'] }}
                                </small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body bg-light-subtle p-4">
                        <form wire:submit.prevent="save">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">تاريخ الجلسة</label>
                                    <input type="date" class="form-control" wire:model.defer="session_date">
                                    @error('session_date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الوقت</label>
                                    <input type="time" class="form-control" wire:model.defer="session_time">
                                    @error('session_time') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">الموقع</label>
                                    <input type="text" class="form-control" wire:model.defer="location">
                                    @error('location') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">ملاحظات</label>
                                    <textarea class="form-control" wire:model.defer="notes" rows="3"></textarea>
                                    @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-12 text-end mt-3">
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                        <i class="ri-save-line me-1"></i> حفظ الجلسة
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
