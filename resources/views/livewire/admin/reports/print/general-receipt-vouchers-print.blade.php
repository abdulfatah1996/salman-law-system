<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <title>تقرير سندات القبض العامة</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo&display=swap');

        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            margin: 2cm 1.5cm;
            color: #000;
            background: #fff;
            font-size: 14px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo-container img {
            height: 70px;
            object-fit: contain;
        }

        .report-info {
            text-align: right;
            margin-bottom: 15px;
            font-weight: 600;
            font-size: 15px;
            border-bottom: 1px solid #000;
            padding-bottom: 6px;
        }

        .report-info div {
            margin-bottom: 6px;
        }

        .report-info span.label {
            font-weight: 700;
            margin-left: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-bottom: 0;
        }

        thead {
            background-color: #000;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
        }

        thead th {
            padding: 10px 12px;
            border: 1px solid #000;
            text-align: right;
            user-select: none;
        }

        tbody tr {
            border-bottom: 1px solid #000;
            background-color: #fff;
        }

        tbody td {
            padding: 10px 12px;
            text-align: right;
            border: 1px solid #000;
            color: #000;
        }

        tbody td:first-child {
            font-weight: 600;
        }

        tbody tr:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body onload="window.print(); window.onafterprint = function() { window.close(); }">

    <div class="logo-container">
        <img src="{{ asset('assets/images/logo-dark.png') }}" alt="شعار المؤسسة" />
    </div>

    <div class="report-info">
        <div><span class="label">اسم التقرير:</span> تقرير سندات القبض العامة</div>
        <div><span class="label">عدد السندات:</span> {{ $receipts->count() }}</div>
        <div><span class="label">تاريخ الطباعة:</span> {{ date('Y-m-d') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>رقم السند</th>
                <th>تاريخ السند</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>الوصف</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($receipts as $receipt)
                <tr>
                    <td>{{ $receipt->receipt_number }}</td>
                    <td>{{ $receipt->receipt_date ? $receipt->receipt_date->format('Y-m-d') : '' }}</td>
                    <td>{{ number_format($receipt->amount, 2) }}</td>
                    <td>{{ $receipt->payment_method }}</td>
                    <td>{{ $receipt->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
