<div>
    <div class="table-responsive">
        <!-- فلاتر البحث -->
        <div class="row mb-4 g-2">
            <div class="col-md-3">
                <label class="form-label fw-bold">طريقة الدفع:</label>
                <select class="form-select shadow-sm" wire:model.live="payment_method">
                    <option value="">الكل</option>
                    <option value="cash">نقدًا</option>
                    <option value="cheque">شيك</option>
                    <option value="bank_transfer">تحويل بنكي</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">تاريخ السند:</label>
                <input type="date" class="form-control shadow-sm" wire:model.live="receipt_date">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">القضية:</label>
                <select class="form-select shadow-sm" wire:model.live="legal_case_id">
                    <option value="">كل القضايا</option>
                    @foreach ($cases as $case)
                        <option value="{{ $case->id }}">{{ $case->case_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم السند</th>
                    <th>التاريخ</th>
                    <th>القضية</th>
                    <th>
                        المبلغ
                        <span class="badge bg-success-subtle text-success p-1 fw-bold" style="font-size: 0.5rem;">
                            ريال سعودي
                        </span>

                    </th>
                    <th>طريقة الدفع</th>
                    <th>مقابل</th>
                    <th>الخيارات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $index => $voucher)
                    <tr wire:key="voucher-{{ $voucher->id }}">
                        <td class="text-muted">{{ $vouchers->firstItem() + $index }}</td>

                        <td class="fw-bold text-primary">
                            <i class="ri-file-list-3-line me-1"></i>{{ $voucher->receipt_number ?? '-' }}
                        </td>

                        <td>
                            <i class="ri-calendar-line me-1 text-muted"></i>
                            {{ $voucher->receipt_date?->format('Y-m-d') ?? '-' }}
                        </td>

                        <td>
                            <span class="badge bg-info-subtle text-info fw-medium">
                                {{ $voucher->legalCase?->case_name ?? 'عام' }}
                            </span>
                        </td>

                        <td>
                            <span class="text-success fw-bold d-inline-flex align-items-center gap-1">
                                {{ number_format($voucher->amount, 2) }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-success-subtle text-dark">
                                {{ $voucher->payment_method_label ?? '-' }}
                            </span>
                        </td>


                        <td>{{ $voucher->description ?? '-' }}</td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <!-- زر التعديل -->
                                <livewire:admin.receipts.edit-receipt-modal :receipt="$voucher" :key="'edit-' . $voucher->id" />


                                <!-- زر الحذف -->
                                <livewire:admin.receipts.delete-receipt-modal :receiptId="$voucher->id" :key="'delete-' . $voucher->id" />

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-muted">لا توجد سندات قبض حالياً.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $vouchers->links() }}
    </div>
</div>
