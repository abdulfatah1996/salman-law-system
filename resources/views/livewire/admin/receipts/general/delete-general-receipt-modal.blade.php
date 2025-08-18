<div>
    <!-- زر حذف أنيق -->
    <button type="button"
        wire:click="openModal({{ $receiptId }})"
        class="btn btn-sm btn-outline-danger shadow-sm"
        title="حذف السند">
        <i class="ri-delete-bin-line"></i>
    </button>

    <!-- مودال الحذف -->
    @if ($show)
        <div class="modal fade show d-block" tabindex="-1"
            style="background: rgba(0, 0, 0, 0.2); backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
                <div class="modal-content border-0 shadow rounded-5 overflow-hidden">

                    <!-- أيقونة تحذير -->
                    <div class="text-center pt-4">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                            style="width: 70px; height: 70px;">
                            <i class="ri-delete-bin-6-line fs-2"></i>
                        </div>
                    </div>

                    <!-- العنوان -->
                    <div class="text-center px-4 pt-3">
                        <h5 class="fw-bold text-danger">تأكيد حذف السند</h5>
                        <p class="text-muted small mt-2">
                            هل أنت متأكد أنك تريد حذف هذا السند؟<br>لن تتمكن من استرجاعه لاحقًا.
                        </p>
                    </div>

                    <!-- تفاصيل السند -->
                    <div class="px-4 mt-3">
                        <div class="bg-light rounded-3 p-3 small text-muted">
                            <div>
                                <strong><i class="ri-hashtag me-1"></i> رقم السند:</strong> {{ $receipt_number }}
                            </div>
                            <div>
                                <strong><i class="ri-money-dollar-circle-line me-1"></i> المبلغ:</strong> {{ number_format($amount, 2) }} شيكل
                            </div>
                        </div>
                    </div>

                    <!-- أزرار التحكم -->
                    <div class="d-flex justify-content-between px-4 py-4 bg-white mt-3 border-top">
                        <button wire:click="closeModal"
                            class="btn btn-outline-secondary rounded-pill px-4">
                            تراجع
                        </button>
                        <button wire:click="delete"
                            class="btn btn-danger rounded-pill px-4 shadow-sm">
                            <i class="ri-delete-bin-line me-1"></i> حذف نهائي
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
