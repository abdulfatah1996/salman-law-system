<div>
    {{-- زر فتح المودال: مرّر رقم الفاتورة الصحيح --}}
    <button wire:click="openModal({{ $invoice->id ?? $invoice_id }})" class="btn btn-sm btn-outline-warning">
        <i class="las la-edit fs-4"></i>
    </button>

    @if ($show)
        <div class="modal fade show bg-transparent" tabindex="-1" style="display:block" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-0 border-0 shadow-lg overflow-hidden">

                    {{-- Header --}}
                    <div class="modal-header border-bottom border-1 border-warning py-3 px-4 bg-warning text-white">
                        <div class="d-flex align-items-center">
                            <div class="bg-white text-warning rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm"
                                style="width:42px;height:42px;">
                                <i class="ri-edit-line fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-white">تعديل الفاتورة</h5>
                                <small class="d-block mt-1 text-light">
                                    <i class="ri-information-line me-1"></i>
                                    يمكنك تعديل بيانات الفاتورة والعناصر المرتبطة
                                </small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    {{-- Body --}}
                    <div class="modal-body bg-light-subtle p-4">
                        <form wire:submit.prevent="update">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">رقم الفاتورة</label>
                                    <input type="text" class="form-control" wire:model.defer="invoice_number">
                                    @error('invoice_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تاريخ الفاتورة</label>
                                    {{-- ✅ لازم تكون قيمة Y-m-d --}}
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
                                    <label class="form-label">الخصم</label>
                                    <input type="number" class="form-control" min="0" step="0.01"
                                        wire:model.defer="discount">
                                    @error('discount')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">ملاحظات</label>
                                    <textarea class="form-control" rows="2" wire:model.defer="notes"></textarea>
                                    @error('notes')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- items --}}
                                <div class="col-md-12">
                                    <hr>
                                    <h6 class="fw-bold"><i class="ri-list-check-2"></i> عناصر الفاتورة</h6>

                                    @foreach ($items as $index => $item)
                                        <div class="row g-2 mb-2 align-items-center"
                                            wire:key="edit-item-{{ $index }}">
                                            <div class="col-md-5">
                                                <input type="text" class="form-control" placeholder="البيان"
                                                    wire:model.defer="items.{{ $index }}.description">
                                                @error("items.$index.description")
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control" min="1" step="1"
                                                    placeholder="الكمية"
                                                    wire:model.defer="items.{{ $index }}.quantity">
                                                @error("items.$index.quantity")
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" class="form-control" min="0" step="0.01"
                                                    placeholder="سعر الوحدة"
                                                    wire:model.defer="items.{{ $index }}.unit_price">
                                                @error("items.$index.unit_price")
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    wire:click="removeItem({{ $index }})">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="text-end">
                                        <button type="button" class="btn btn-outline-warning btn-sm"
                                            wire:click="addItem">
                                            <i class="ri-add-line"></i> إضافة عنصر
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-warning btn-sm fw-bold">
                                    <i class="ri-check-line me-1"></i> تحديث الفاتورة
                                </button>
                                <button type="button" class="btn btn-light border"
                                    wire:click="closeModal">إلغاء</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
