<div>
    <!-- البحث -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="ابحث عن رقم الفاتورة أو اسم العميل..."
                wire:model.live="search">
        </div>
    </div>

    <!-- الجدول -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم الفاتورة</th>
                    <th>التاريخ</th>
                    <th>اسم العميل</th>
                    <th>رقم الهاتف</th>
                    <th>الحالة</th>
                    <th>الإجمالي</th>
                    <th>الخصم</th>
                    <th>الصافي</th>
                    <th>الخيارات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $index => $invoice)
                    <tr wire:key="invoice-{{ $invoice->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->invoice_date }}</td>
                        <td>{{ $invoice->client_name }}</td>
                        <td>{{ $invoice->client_phone ?? '—' }}</td>
                        <td>
                            <span
                                class="badge rounded-pill  @if ($invoice->status === 'مدفوعة') bg-success-subtle text-success @elseif($invoice->status === 'بانتظار السداد') bg-warning-subtle text-warning @else bg-secondary-subtle text-secondary @endif px-3 py-1 fw-semibold">
                                {{ $invoice->status }}
                            </span>
                        </td>


                        <td class="text-success fw-bold">{{ number_format($invoice->total, 2) }}</td>
                        <td class="text-danger">{{ number_format($invoice->discount, 2) }}</td>
                        <td class="fw-bold">{{ number_format($invoice->net_total, 2) }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                @livewire('admin.invoices.edit-invoice-modal', ['invoice_id' => $invoice->id], key('edit-invoice-' . $invoice->id))
                                @livewire('admin.invoices.delete-invoice-modal', ['invoiceId' => $invoice->id], key('delete-invoice-' . $invoice->id))


                                @if ($invoice->status === 'بانتظار السداد')
                                    @livewire('admin.invoices.invoice-payment-modal', ['invoice' => $invoice], key('payment-invoice-' . $invoice->id))
                                @endif

                                <a href="{{ route('admin.invoices.show', $invoice->id) }}"
                                    class="btn btn-outline-info btn-sm">
                                    <i class="las la-eye fs-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">لا توجد فواتير مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- روابط الترقيم -->
    <div class="mt-3">
        {{ $invoices->links() }}
    </div>
</div>
