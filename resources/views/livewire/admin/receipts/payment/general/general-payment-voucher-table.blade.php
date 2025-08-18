<div>
    <!-- شريط البحث -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="ابحث عن رقم السند أو الجهة..." wire:model.live="search">
        </div>
    </div>

    <!-- جدول السندات -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم السند</th>
                    <th>التاريخ</th>
                    <th>إلى</th>
                    <th>المبلغ</th>
                    <th>الطريقة</th>
                    <th>السبب</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $index => $voucher)
                    <tr wire:key="voucher-{{ $voucher->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $voucher->payment_number }}</td>
                        <td>{{ $voucher->payment_date?->format('Y-m-d') }}</td>
                        <td>{{ $voucher->to }}</td>
                        <td>{{ number_format($voucher->amount, 2) }} شيكل</td>
                        <td>
                            <span class="badge bg-success-subtle text-dark">
                                {{ $voucher->payment_method_label ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $voucher->description }}</td>
                        <td class="d-flex justify-content-center gap-1">
                            <livewire:admin.receipts.payment.general.edit-general-payment-voucher-modal
                                :voucher-id="$voucher->id" :key="'edit-general-' . $voucher->id" />

                            <livewire:admin.receipts.payment.general.delete-general-payment-voucher-modal
                                :voucher-id="$voucher->id" :key="'delete-general-' . $voucher->id" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-muted">لا توجد سندات صرف عامة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ترقيم الصفحات -->
    <div class="mt-3">
        {{ $vouchers->links() }}
    </div>
</div>
