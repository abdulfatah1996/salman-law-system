<div>
    <div class="row justify-content-center">
        <div class="col-xxl-9">
            <div class="card" id="printable-area" style="direction: rtl; font-family: 'Tahoma', sans-serif;">
                <div class="row">
                    {{-- Header --}}
                    <div class="col-lg-12">
                        <div class="card-header border-bottom-dashed p-4 d-flex justify-content-between flex-wrap">
                            <div>
                                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="logo dark" height="50" />
                                <div class="mt-4">
                                    <h6 class="text-muted text-uppercase fw-semibold">العنوان</h6>
                                    <p class="text-muted mb-1">الجبيل، طريق الملك عبدالعزيز، برج 101 للأعمال</p>
                                    <p class="text-muted mb-0"><span>الرمز البريدي:</span> 11564</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5 class="mb-1 fw-bold">مكتب المحامي سلمان الزهراني</h5>
                                <h6 class="mb-1"><span class="text-muted fw-normal">الترخيص المهني:</span> 46360</h6>
                                <h6 class="mb-1"><span class="text-muted fw-normal">السجل:</span> 7049965184</h6>
                                <h6 class="mb-1"><span class="text-muted fw-normal">الجوال:</span> 0550648888</h6>
                                <h6 class="mb-1"><span class="text-muted fw-normal">البريد:</span> law@alzahrani.sa
                                </h6>
                                <h6 class="mb-0"><span class="text-muted fw-normal">الموقع:</span>
                                    <a href="https://alzahrani.sa" class="link-primary" target="_blank">alzahrani.sa</a>
                                </h6>
                            </div>
                        </div>
                    </div>

                    {{-- Invoice summary --}}
                    <div class="col-lg-12">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-lg-3 col-6">
                                    <p class="text-muted mb-2 text-uppercase fw-semibold">رقم الفاتورة</p>
                                    <h5 class="fs-14 mb-0">#{{ $invoice->invoice_number }}</h5>
                                </div>
                                <div class="col-lg-3 col-6">
                                    <p class="text-muted mb-2 text-uppercase fw-semibold">التاريخ</p>
                                    <h5 class="fs-14 mb-0" style="font-family: monospace;">
                                        {{ optional($invoice->invoice_date)->locale('ar')->translatedFormat('d M Y') ?? '-' }}

                                    </h5>
                                </div>
                                <div class="col-lg-3 col-6">
                                    <p class="text-muted mb-2 text-uppercase fw-semibold">حالة الدفع</p>
                                    @if ($invoice->status == 'مدفوعة')
                                        <span class="badge bg-success-subtle text-success fs-11">مدفوعة</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning fs-11">بانتظار السداد</span>
                                    @endif
                                </div>
                                <div class="col-lg-3 col-6">
                                    <p class="text-muted mb-2 text-uppercase fw-semibold">المبلغ الإجمالي</p>
                                    <h5 class="fs-14 mb-0">ر.س {{ number_format($invoice->net_total, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Client details --}}
                    <div class="col-lg-12">
                        <div class="card-body p-4 border-top border-top-dashed">
                            <h6 class="text-muted text-uppercase fw-semibold mb-3">تفاصيل العميل</h6>
                            <p class="fw-medium mb-2">{{ $invoice->client_name }}</p>
                            <p class="text-muted mb-1">رقم الهاتف: {{ $invoice->client_phone ?? '-' }}</p>
                            @if ($invoice->notes)
                                <p class="text-muted mb-1"><strong>ملاحظات:</strong> {{ $invoice->notes }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Items table --}}
                    <div class="col-lg-12">
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-borderless text-center table-nowrap align-middle mb-0">
                                    <thead>
                                        <tr class="table-active">
                                            <th scope="col" style="width: 50px;">#</th>
                                            <th scope="col" class="text-start">تفاصيل المنتج</th>
                                            <th scope="col">السعر</th>
                                            <th scope="col">الكمية</th>
                                            <th scope="col" class="text-end">المبلغ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($invoice->items as $index => $item)
                                            <tr>
                                                <th scope="row">{{ $index + 1 }}</th>
                                                <td class="text-start">
                                                    <span class="fw-medium">{{ $item->description }}</span>
                                                </td>
                                                <td>ر.س {{ number_format($item->unit_price, 2) }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td class="text-end">ر.س {{ number_format($item->total, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Totals --}}
                            <div class="border-top border-top-dashed mt-2">
                                <table class="table table-borderless table-nowrap align-middle mb-0 ms-auto"
                                    style="width: 250px;">
                                    <tbody>
                                        <tr>
                                            <td>المجموع الفرعي</td>
                                            <td class="text-end">ر.س {{ number_format($invoice->total, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>الخصم</td>
                                            <td class="text-end">ر.س {{ number_format($invoice->discount, 2) }}</td>
                                        </tr>
                                        <tr class="border-top border-top-dashed fs-15">
                                            <th scope="row">المبلغ النهائي</th>
                                            <th class="text-end">ر.س {{ number_format($invoice->net_total, 2) }}</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Actions --}}
                            <div class="mt-4 d-print-none text-end">
                                <button onclick="printInvoice()" class="btn btn-success">
                                    <i class="ri-printer-line align-bottom me-1"></i> طباعة
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Fixed footer (legal line) --}}
                    <div class="invoice-footer text-center px-4 py-2">
                        الجبيل، طريق الملك عبدالعزيز، برج 101 للأعمال — الترخيص رقم: 46360 — س: 7049965184 — جوال:
                        0550648888
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Print script --}}
    <script>
        function printInvoice() {
            const printContents = document.getElementById('printable-area').innerHTML;
            const originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>

    {{-- Styles --}}
    <style>
        .invoice-footer {
            border-top: 1px dashed #777;
            font-size: 12px;
            color: #333;
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            #printable-area,
            #printable-area * {
                visibility: visible !important;
            }

            #printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                font-size: 14pt;
                padding-bottom: 2.2cm !important;
                /* space for footer */
                background: #fff !important;
                color: #000 !important;
            }

            /* Force table borders for B/W printing */
            table th,
            table td {
                border: 1px solid #000 !important;
                padding: 8px !important;
            }

            .table-active {
                background: #f0f0f0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Fix footer at bottom */
            .invoice-footer {
                position: fixed;
                bottom: 1.2cm;
                left: 0;
                right: 0;
                border-top: 1px dashed #000 !important;
                padding-top: 6px !important;
            }
        }
    </style>
</div>
