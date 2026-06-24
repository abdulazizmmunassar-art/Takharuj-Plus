<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">

<style>
@font-face {
    font-family: 'Cairo';
    src: url('{{ public_path('fonts/Cairo-Regular.ttf') }}') format('truetype');
}

body {
    font-family: 'Cairo', sans-serif;
    direction: rtl;
    text-align: right;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
}

th {
    background: #f5f5f5;
}
</style>

</head>
<body>

<h2>مشاريع التخرج</h2>

<table>
    <thead>
        <tr>
            <th>الاسم</th>
            <th>التفاصيل</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row->name }}</td>
            <td>{{ $row->details }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>