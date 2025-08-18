<div>
    <!-- زر فتح المودال -->
    <button type="button" class="btn btn-sm btn-primary" wire:click="openModal">
        <i class="ri-add-line me-1"></i> فاتورة جديدة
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
                                <i class="ri-file-list-3-line fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-white">إضافة فاتورة</h5>
                                <small class="d-block mt-1 text-light">
                                    <i class="ri-information-line me-1"></i>
                                    أدخل بيانات الفاتورة والعناصر المرتبطة بها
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
                                    <label class="form-label">رقم الفاتورة</label>
                                    <input type="text" class="form-control" wire:model.defer="invoice_number" readonly>
                                    @error('invoice_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تاريخ الفاتورة</label>
                                    <input type="date" class="form-control" wire:model.defer="invoice_date">
                                    @error('invoice_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">اسم العميل</label>
                                    <input type="text" class="form-control" wire:model.defer="client_name">
                                    @error('client_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">رقم الجوال</label>
                                    <input type="text" class="form-control" wire:model.defer="client_phone">
                                    @error('client_phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">قيمة الخصم</label>
                                    <input type="number" min="0" class="form-control" wire:model.defer="discount" placeholder="0.00">
                                    @error('discount')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">المجموع قبل الخصم</label>
                                    <input type="text" class="form-control bg-light" value="{{ number_format($total, 2) }}" readonly>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">ملاحظات</label>
                                    <textarea class="form-control" rows="2" wire:model.defer="notes"></textarea>
                                    @error('notes')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- عناصر الفاتورة -->
                                <div class="col-md-12">
                                    <hr>
                                    <h6 class="fw-bold"><i class="ri-list-check-2"></i> عناصر الفاتورة</h6>

                                    @foreach ($items as $index => $item)
                                        <div class="row g-2 mb-2 align-items-center" wire:key="item-{{ $index }}">
                                            <div class="col-md-5">
                                                <input type="text" class="form-control" placeholder="البيان"
                                                    wire:model.defer="items.{{ $index }}.description">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control" min="1"
                                                    wire:model.defer="items.{{ $index }}.quantity"
                                                    placeholder="الكمية">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" class="form-control" min="0"
                                                    wire:model.defer="items.{{ $index }}.unit_price"
                                                    placeholder="سعر الوحدة">
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    wire:click="removeItem({{ $index }})">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                            @error("items.$index.description")
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    @endforeach

                                    <div class="text-end mt-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                            wire:click="addItem">
                                            <i class="ri-add-line"></i> إضافة عنصر
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                    <i class="ri-check-line me-1"></i> حفظ الفاتورة
                                </button>
                                <button type="button" class="btn btn-light border" wire:click="closeModal">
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
