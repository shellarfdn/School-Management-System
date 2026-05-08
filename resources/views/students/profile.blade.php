@extends('layouts.admin')

@section('content')

<style>
    .table th, 
    .table td {
        padding: 12px 20px;
        vertical-align: middle;
        font-size : 16px;
    }

    .table th {
        font-weight: 600;
        font-size : 16px;
        color: #000000;
    }
</style>

<div class="card">
    <div class="card-header">
        <h4 class="m-0">Student Profile</h4>
    </div>

    <div class="card-body">
        <table class="table table-borderless">
            <colgroup><col style="width: 300px;"><col></colgroup>

            <tr>
                <th>Nama:</th>
                <td>{{ $student->name }}</td>
            </tr>
            <tr>
                <th>Email:</th>
                <td>{{ $student->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Class:</th>
                <td>{{ $student->classRoom->class_name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Subject:</th>
                <td>
                     @if($student->subjects->count())
                    <ul class="mb-0 ps-3">
                        @foreach($student->subjects as $subject)
                        <li class="fs-6">
                            {{ $subject->subject_name }}
                        </li>
                        @endforeach
                    </ul>
                    @else
                        <span>-</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Student Number:</th>
                <td>{{ $student->student_number }}</td>
            </tr>
            <tr>
                <th>Gender:</th>
                <td>{{ $student->gender }}</td>
            </tr>
            <tr>
                <th>Date of Birth:</th>
                <td>{{ $student->date_of_birth }}</td>
            </tr>
            <tr>
                <th>Photo</th>
                <td>
                    <img src="{{ asset('storage/photos/students/' . $student->photo) }}" 
                        width="100"
                        alt="{{ $student->name }}">
                </td>
            </tr>
        </table>
    </div>
</div>

@endsection