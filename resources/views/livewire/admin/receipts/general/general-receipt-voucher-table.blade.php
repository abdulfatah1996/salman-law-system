<div>
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="ابحث عن رقم السند أو الجهة..." wire:model.live="search">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم السند</th>
                    <th>التاريخ</th>
                    <th>من</th>
                    <th>
                        المبلغ
                        <span class="badge bg-success-subtle text-success p-1 fw-bold" style="font-size: 0.5rem;">
                            ريال سعودي
                        </span>

                    </th>
                    <th>طريقة الدفع</th>
                    <th>الوصف</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $index => $voucher)
                    <tr wire:key="voucher-{{ $voucher->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $voucher->receipt_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($voucher->receipt_date)->format('Y-m-d') }}</td>
                        <td>{{ $voucher->received_from }}</td>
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
                        <td>{{ $voucher->description }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <!-- زر التعديل -->
                                @livewire('admin.receipts.general.edit-general-receipt-modal', ['voucherId' => $voucher->id], key($voucher->id))
                                <!-- زر الحذف -->
                                @livewire('admin.receipts.general.delete-general-receipt-modal', ['receiptId' => $voucher->id, 'receipt_number' => $voucher->receipt_number, 'amount' => $voucher->amount], key('delete-' . $voucher->id))
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">لا توجد بيانات حتى الآن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $vouchers->links() }}
    </div>
</div>
