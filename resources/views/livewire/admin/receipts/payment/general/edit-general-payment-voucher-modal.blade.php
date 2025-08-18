<div>
    <!-- زر فتح المودال -->
    <button type="button" class="btn btn-sm btn-outline-warning" wire:click="openModal" title="تعديل">
        <i class="ri-edit-line"></i>
    </button>

    <!-- المودال -->
    @if ($show)
        <div class="modal fade show bg-transparent" tabindex="-1" style="display: block;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-0 border-0 shadow-lg overflow-hidden">

                    <div class="modal-header border-bottom border-1 border-warning py-3 px-4 bg-warning text-white">
                        <div class="d-flex align-items-center">
                            <div class="bg-white text-warning rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm"
                                style="width: 42px; height: 42px;">
                                <i class="ri-pencil-line fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-white">
                                    تعديل سند صرف قيد
                                </h5>
                                <small class="d-block mt-1 text-light">
                                    رقم السند: <strong>{{ $payment_number }}</strong>
                                </small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body bg-light-subtle p-4">
                        <form wire:submit.prevent="update">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">تاريخ السند</label>
                                    <input type="date" class="form-control" wire:model.defer="payment_date">
                                    @error('payment_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">رقم السند</label>
                                    <input type="text" class="form-control" wire:model.defer="payment_number"
                                        readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">المبلغ</label>
                                    <input type="number" step="0.01" class="form-control" wire:model.defer="amount">
                                    @error('amount')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">طريقة الدفع</label>
                                    <select class="form-select" wire:model.lazy="payment_method">
                                        <option value="">اختر...</option>
                                        <option value="cash">نقداً</option>
                                        <option value="bank_transfer">تحويل بنكي</option>
                                        <option value="cheque">شيك</option>
                                    </select>
                                    @error('payment_method')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                @if (in_array($payment_method, ['bank_transfer', 'cheque']))
                                    <div class="col-md-6">
                                        <label class="form-label">اسم البنك</label>
                                        <input type="text" class="form-control" wire:model.defer="bank_name">
                                        @error('bank_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                @endif

                                @if ($payment_method === 'cheque')
                                    <div class="col-md-6">
                                        <label class="form-label">رقم الشيك</label>
                                        <input type="text" class="form-control" wire:model.defer="cheque_number">
                                        @error('cheque_number')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                @endif


                                <div class="col-md-12">
                                    <label class="form-label">دفع إلى</label>
                                    <input type="text" class="form-control" wire:model.defer="to"
                                        placeholder="اسم الجهة">
                                    @error('to')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">مقابل</label>
                                    <textarea class="form-control" wire:model.defer="description" rows="2" placeholder="السبب أو الغرض من السند"></textarea>
                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-warning btn-sm text-white fw-bold">
                                    <i class="ri-save-line me-1"></i> حفظ التعديل
                                </button>
                                <button type="button" class="btn btn-light btn-sm border"
                                    wire:click="closeModal">إلغاء</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
