<div>
    <!-- زر الحذف -->
    <button wire:click="openModal" class="btn btn-sm btn-outline-danger shadow-sm" title="حذف">
        <i class="ri-delete-bin-line"></i>
    </button>

    <!-- المودال -->
    @if ($show)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0, 0, 0, 0.4); backdrop-filter: blur(3px);" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow rounded-3 overflow-hidden">

                    <!-- الأيقونة -->
                    <div class="text-center bg-danger bg-opacity-75 py-4">
                        <div class="bg-white text-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow"
                             style="width: 60px; height: 60px;">
                            <i class="ri-delete-bin-6-line fs-3"></i>
                        </div>
                        <h5 class="mt-3 text-white fw-bold">تأكيد حذف المهمة</h5>
                    </div>

                    <!-- التفاصيل -->
                    <div class="modal-body text-center">
                        <p class="mb-2">هل أنت متأكد من حذف هذه المهمة؟</p>
                        <div class="bg-light rounded p-2 mb-3 small text-muted">
                            {{ $alarm->title }}
                        </div>

                        <div class="d-flex justify-content-center gap-2">
                            <button wire:click="closeModal" type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                تراجع
                            </button>
                            <button wire:click="delete" type="button" class="btn btn-danger btn-sm rounded-pill px-3">
                                حذف نهائي
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
