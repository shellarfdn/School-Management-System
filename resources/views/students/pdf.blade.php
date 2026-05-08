<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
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
            background: #B8D576;
        }
    </style>
</head>
<body>

<h3>Data Siswa</h3>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Student Number</th>
            <th>Class</th>
            <th>Subjects</th>
            <th>Gender</th>
            <th>Date of Birth</th>
            <th>Photo</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->user->email ?? '-' }}</td>
            <td>{{ $student->student_number }}</td>
            <td>{{ $student->classRoom->class_name ?? '-' }}</td>
            <td class="p-2">
                @foreach($student->subjects as $subject)
                    <div class="fs-6">- {{ $subject->subject_name }}</div>
                @endforeach
            </td>
            <td>{{ $student->gender }}</td>
            <td>{{ $student->date_of_birth }}</td>
            <td>
                @if ($student->photo)
                    <img src="{{ public_path('storage/photos/students/' . $student->photo) }}" 
                        width="50"
                        alt="{{ $student->name }}" 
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