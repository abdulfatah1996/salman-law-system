<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <title>تقرير القضايا</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo&display=swap');

    body {
      font-family: 'Cairo', sans-serif;
      direction: rtl;
      margin: 2cm 1.5cm; /* هوامش جانبية أضيق */
      color: #000;
      background: #fff;
      font-size: 14px;
    }

    .logo-container {
      text-align: center;
      margin-bottom: 15px; /* قللت المسافة أسفل اللوغو */
    }

    .logo-container img {
      height: 70px;
      object-fit: contain;
    }

    .report-info {
      text-align: right;
      margin-bottom: 15px; /* قللت المسافة أسفل بيانات التقرير */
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
    <div><span class="label">اسم التقرير:</span> تقرير القضايا</div>
    <div><span class="label">عدد القضايا:</span> {{ $cases->count() }}</div>
    <div><span class="label">تاريخ الطباعة:</span> {{ date('Y-m-d') }}</div>
  </div>

  <table>
    <thead>
      <tr>
        <th>رقم القضية</th>
        <th>اسم القضية</th>
        <th>المحكمة</th>
        <th>الحالة</th>
        <th>تاريخ التسجيل</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($cases as $case)
      <tr>
        <td>{{ $case->case_number }}</td>
        <td>{{ $case->case_name }}</td>
        <td>{{ $case->court_name }}</td>
        <td>{{ $case->case_status_label }}</td>
        <td>{{ $case->created_at->format('Y-m-d') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

</body>

</html>
