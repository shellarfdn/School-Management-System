<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Guru</title>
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
        }
        th {
            background: #9BCF53;
        }
    </style>
</head>
<body>

<h3>Data Guru</h3>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Employee Number</th>
            <th>Subject</th>
            <th>Gender</th>
            <th>Photo</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($teachers as $teacher)
            <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->user->email ?? '-'}}</td>
                <td>{{ $teacher->employee_number }}</td>
                <td>{{ $teacher->subject->subject_name ?? '-'}}</td>
                <td>{{ $teacher->gender }}</td>
                <td>
                    @if ($teacher->photo)
                        <img src="{{ public_path('storage/photos/teachers/' . $teacher->photo) }}" 
                        width="50"
                        alt="{{ $teacher->name }}" 
                        style="width: 50px;">
                    @else
                        No Image
                    @endif

                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>