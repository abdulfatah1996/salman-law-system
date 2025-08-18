<div>
    <!-- زر فتح المودال -->
    <button type="button" class="btn btn-sm btn-primary" wire:click="openModal">
        <i class="ri-add-line me-1"></i> مهمة جديدة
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
                                <i class="ri-task-line fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-white">إضافة مهمة جديدة</h5>
                                <small class="d-block mt-1 text-light">
                                    يمكنك تعبئة بيانات المهمة وتحديد تاريخ التنفيذ والحالة
                                </small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body bg-light-subtle p-4">
                        <form wire:submit.prevent="store">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">عنوان المهمة</label>
                                    <input type="text" class="form-control" wire:model.defer="title">
                                    @error('title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        عدد الأيام قبل التذكير
                                    </label>
                                    <input type="number" class="form-control" wire:model.defer="days_before" min="0" placeholder="0">
                                    @error('days_before')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">الوصف</label>
                                    <textarea class="form-control" rows="3" wire:model.defer="description"></textarea>
                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تاريخ التنفيذ</label>
                                    <input type="date" class="form-control" wire:model.defer="due_date">
                                    @error('due_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">
                                        <i class="la la-tasks me-1 text-primary"></i> الحالة
                                    </label>

                                    <div class="input-group shadow-sm rounded overflow-hidden">
                                        <span class="input-group-text bg-light-subtle text-primary border-0">
                                            <i class="la la-flag-checkered fs-5"></i>
                                        </span>

                                        <select class="form-select border-0" wire:model.defer="is_done">
                                            <option value="0">⏳ معلقة</option>
                                            <option value="1">✅ مكتملة</option>
                                        </select>
                                    </div>

                                    @error('is_done')
                                        <small class="text-danger d-block mt-1">
                                            <i class="la la-exclamation-circle me-1"></i> {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                    <i class="ri-check-line me-1"></i> حفظ المهمة
                                </button>
                                <button type="button" class="btn btn-light border btn-sm" wire:click="closeModal">
                                    إلغاء
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
