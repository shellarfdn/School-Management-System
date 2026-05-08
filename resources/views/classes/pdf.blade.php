<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Kelas</title>
    <style>
        h3 {
            text-align : center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align : center;
        }
        th {
            background: #B5E18B;
        }
    </style>
</head>
<body>

<h3>Data Kelas</h3>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Kelas</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($classes as $class)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $class->class_name }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>