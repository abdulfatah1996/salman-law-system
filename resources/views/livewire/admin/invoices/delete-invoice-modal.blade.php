<div>
    <!-- زر الحذف الأنيق -->
    <button type="button"
        class="btn btn-sm btn-outline-danger shadow-sm"
        wire:click="openModal({{ $invoiceId ?? 0 }})"
        title="حذف السند">
        <i class="las la-trash-alt fs-4"></i>
    </button>

    <!-- المودال العصري -->
    @if ($show)
        <div class="modal fade show d-block" tabindex="-1"
            style="background: rgba(171, 20, 20, 0.25); backdrop-filter: blur(5px);"
            aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
                <div class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">

                    <!-- الأيقونة -->
                    <div class="text-center pt-4">
                        <div class="bg-danger bg-opacity-15 text-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow"
                            style="width: 80px; height: 80px;">
                            <i class="las la-trash-alt fs-1 text-light"></i>
                        </div>
                    </div>

                    <!-- العنوان -->
                    <div class="text-center px-4 pt-3">
                        <h4 class="fw-bold text-danger">تأكيد حذف السند</h4>
                        <p class="text-muted small mt-2">
                            هل أنت متأكد أنك تريد حذف هذا السند؟<br>لن تتمكن من استرجاعه لاحقًا.
                        </p>
                    </div>

                    <!-- التفاصيل -->
                    <div class="px-4 mt-3">
                        <div class="bg-light rounded-4 p-3 small text-muted shadow-sm">
                            <div><strong><i class="ri-hashtag me-1"></i> رقم السند:</strong> {{ $payment_number }}</div>
                            <div><strong><i class="ri-money-dollar-circle-line me-1"></i> المبلغ:</strong> {{ number_format($amount, 2) }} شيكل</div>
                        </div>
                    </div>

                    <!-- الأزرار -->
                    <div class="d-flex justify-content-between px-4 py-4 bg-white mt-4 border-top rounded-bottom-4">
                        <button wire:click="closeModal"
                            class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
                            تراجع
                        </button>
                        <button wire:click="delete"
                            class="btn btn-danger rounded-pill px-4 shadow-sm fw-semibold">
                            <i class="ri-delete-bin-line me-1"></i> حذف نهائي
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
