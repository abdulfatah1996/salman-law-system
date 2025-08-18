<div>
    <button wire:click="openModal" class="btn btn-sm btn-outline-success">
        <i class="las la-credit-card fs-4"></i>
    </button>

    @if ($show)
        <div class="modal show d-block" tabindex="-1" style="background-color: rgba(179, 239, 210, 0.55);" role="dialog"
            aria-modal="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content rounded-4 shadow-lg border-0">

                    <div class="modal-header bg-gradient-success text-white rounded-top-4 shadow-sm">
                        <h5 class="modal-title fw-bold fs-4 d-flex align-items-center gap-2">
                            <i class="las la-file-invoice-dollar"></i>
                            دفع الفاتورة رقم <span class="text-white">{{ $invoice->invoice_number }}</span>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-5 py-4 fs-6">

                        <div class="mb-5 d-flex justify-content-between flex-wrap gap-4">
                            <div class="text-muted d-flex align-items-center gap-2">
                                <i class="las la-calendar-alt fs-5"></i>
                                <span>تاريخ الفاتورة:</span>
                                <span class="fw-semibold">{{ $invoice->invoice_date->format('Y-m-d') }}</span>
                            </div>
                            <div class="text-muted d-flex align-items-center gap-2">
                                <i class="las la-user fs-5"></i>
                                <span>اسم العميل:</span>
                                <span class="fw-semibold">{{ $invoice->client_name }}</span>
                            </div>
                        </div>

                        <table class="table table-striped table-hover rounded-4 overflow-hidden shadow-sm fs-6">
                            <thead class="table-success text-success">
                                <tr class="text-center align-middle">
                                    <th class="py-3">البيان</th>
                                    <th class="py-3">الكمية</th>
                                    <th class="py-3">سعر الوحدة (ر.س)</th>
                                    <th class="py-3">الإجمالي (ر.س)</th>
                                </tr>
                            </thead>
                            <tbody class="text-center align-middle">
                                @foreach ($invoice->items as $item)
                                    <tr>
                                        <td class="text-start ps-4">{{ $item->description }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->unit_price, 2) }}</td>
                                        <td>{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end gap-5 mt-4 fs-5 fw-semibold text-dark">
                            <div>
                                المجموع:
                                <span class="text-success">{{ number_format($invoice->total, 2) }} ر.س</span>
                            </div>
                            <div>
                                الخصم:
                                <span class="text-danger">{{ number_format($invoice->discount, 2) }} ر.س</span>
                            </div>
                            <div>
                                الصافي:
                                <span class="text-primary">{{ number_format($invoice->net_total, 2) }} ر.س</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-3 pb-4 px-5">
                        <button wire:click="confirmPayment"
                            class="btn btn-success shadow-sm px-4 py-2 fw-semibold fs-6 d-flex align-items-center gap-2">
                            <i class="las la-check-circle fs-5"></i> تأكيد الدفع
                        </button>
                        <button wire:click="closeModal"
                            class="btn btn-outline-secondary shadow-sm px-4 py-2 fw-semibold fs-6">
                            إلغاء
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
