<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <title>تقرير الأرصدة المستحقة</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo&display=swap');

        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            margin: 2cm 1.5cm;
            /* هوامش جانبية أضيق */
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
        <div><span class="label">اسم التقرير:</span> تقرير الأرصدة المستحقة (رصيد العملاء)</div>
        <div><span class="label">عدد العملاء:</span> {{ $clients->count() }}</div>
        @if (!empty($date_from) || !empty($date_to))
            <div>
                <span class="label">الفترة:</span>
                {{ $date_from ?? '---' }} إلى {{ $date_to ?? '---' }}
            </div>
        @endif
        <div><span class="label">تاريخ الطباعة:</span> {{ ($generated_at ?? now())->format('Y-m-d') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>اسم العميل</th>
                <th>الهاتف</th>
                <th>عدد القضايا</th>
                <th>إجمالي المقبوض</th>
                <th>إجمالي المصروف</th>
                <th>الرصيد</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clients as $row)
                <tr>
                    <td>{{ $row['client_name'] }}</td>
                    <td>{{ $row['client_phone'] ?: '-' }}</td>
                    <td>{{ $row['cases_count'] }}</td>
                    <td>{{ number_format($row['total_received'], 2) }}</td>
                    <td>{{ number_format($row['total_paid'], 2) }}</td>
                    <td><strong>{{ number_format($row['balance'], 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
