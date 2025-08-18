<div>
    <!-- زر فتح المودال -->
    <button type="button" class="btn btn-sm btn-primary" wire:click="openModal">
        <i class="ri-add-line me-1"></i> إضافة سند صرف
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
                                <i class="ri-bank-card-line fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-white">إضافة سند صرف</h5>
                                <small class="d-block mt-1 text-light">
                                    الرجاء تعبئة كافة البيانات المالية بدقة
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
                                    <label class="form-label">تاريخ السند</label>
                                    <input type="date" class="form-control" wire:model.defer="payment_date">
                                    @error('payment_date')
                                        <small class="text-primary">{{ $message }}</small>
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
                                    <select class="form-select shadow-sm" wire:model.live="payment_method">
                                        <option value="">الكل</option>
                                        <option value="cash">نقدًا</option>
                                        <option value="cheque">شيك</option>
                                        <option value="bank_transfer">تحويل بنكي</option>
                                    </select>
                                    @error('payment_method')
                                        <small class="text-primary">{{ $message }}</small>
                                    @enderror
                                </div>

                                @if (in_array($payment_method, ['تحويل بنكي', 'شيك']))
                                    <div class="col-md-6">
                                        <label class="form-label">اسم البنك</label>
                                        <input type="text" class="form-control" wire:model.defer="bank_name">
                                        @error('bank_name')
                                            <small class="text-primary">{{ $message }}</small>
                                        @enderror
                                    </div>
                                @endif

                                @if ($payment_method === 'شيك')
                                    <div class="col-md-6">
                                        <label class="form-label">رقم الشيك</label>
                                        <input type="text" class="form-control" wire:model.defer="cheque_number">
                                        @error('cheque_number')
                                            <small class="text-primary">{{ $message }}</small>
                                        @enderror
                                    </div>
                                @endif

                                <div class="col-md-6">
                                    <label class="form-label">دُفع إلى</label>
                                    <input type="text" class="form-control" wire:model.defer="to"
                                        placeholder="اسم المستفيد">
                                    @error('to')
                                        <small class="text-primary">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">اسم القضية</label>
                                    <select class="form-select" wire:model.defer="legal_case_id">
                                        <option value="">اختر القضية</option>
                                        @foreach ($legalCases as $case)
                                            <option value="{{ $case->id }}">{{ $case->case_number }} -
                                                {{ $case->case_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('legal_case_id')
                                        <small class="text-primary">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">مقابل</label>
                                    <textarea class="form-control" wire:model.defer="description" rows="2" placeholder="سبب الصرف أو الغرض منه"></textarea>
                                    @error('description')
                                        <small class="text-primary">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                    <i class="ri-check-line me-1"></i> حفظ السند
                                </button>
                                <button type="button" class="btn btn-light btn-sm border" wire:click="closeModal">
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
