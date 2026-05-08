<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Subject</title>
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
            background: #D8E983;
        }
    </style>
</head>
<body>

<h3>Data Subject</h3>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode Subject</th>
            <th>Nama Subject</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($subjects as $subject)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $subject->subject_code }}</td>
            <td>{{ $subject->subject_name }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>