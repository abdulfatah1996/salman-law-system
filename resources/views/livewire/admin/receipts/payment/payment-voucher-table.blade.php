<div>

    <!-- الفلترة والبحث -->
    <div class="row mb-3">
        <div class="col-md-3">
            <label class="form-label fw-bold">طريقة الدفع:</label>
            <select class="form-select shadow-sm" wire:model.live="payment_method">
                <option value="">الكل</option>
                <option value="cash">نقدًا</option>
                <option value="cheque">شيك</option>
                <option value="bank_transfer">تحويل بنكي</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">البحث:</label>
            <input type="text" class="form-control" placeholder="ابحث عن رقم السند أو الجهة..."
                wire:model.live="search">
        </div>
    </div>

    <!-- جدول العرض -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم السند</th>
                    <th>رقم القضية</th>
                    <th>اسم القضية</th>
                    <th>التاريخ</th>
                    <th>دُفِع إلى</th>
                    <th>المبلغ <span class="badge bg-success-subtle text-success">ريال سعودي</span></th>
                    <th>طريقة الدفع</th>
                    <th>الوصف</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $index => $voucher)
                    <tr wire:key="voucher-{{ $voucher->id }}">
                        <td>{{ $vouchers->firstItem() + $index }}</td>
                        <td>{{ $voucher->payment_number }}</td>
                        <td>{{ $voucher->legalCase->case_number ?? '-' }}</td>
                        <td>{{ $voucher->legalCase->case_name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($voucher->payment_date)->format('Y-m-d') }}</td>
                        <td>{{ $voucher->to }}</td>
                        <td class="text-success fw-bold">{{ number_format($voucher->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-dark">
                                {{ $voucher->payment_method_label ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $voucher->description }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <livewire:admin.receipts.payment.edit-payment-voucher-modal :voucher-id="$voucher->id"
                                    :key="'edit-' . $voucher->id" />
                                <livewire:admin.receipts.payment.delete-payment-voucher-modal :voucher-id="$voucher->id"
                                    :key="'delete-' . $voucher->id" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">لا توجد سندات مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- روابط الترقيم -->
    <div class="mt-3">
        {{ $vouchers->links() }}
    </div>
</div>
