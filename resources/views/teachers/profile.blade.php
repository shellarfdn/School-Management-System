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
        <h4 class="m-0">Teacher Profile</h4>
    </div>

    <div class="card-body">
        <table class="table table-borderless">
            <colgroup><col style="width: 300px;"><col></colgroup>

            <tr>
                <th>Nama:</th>
                <td>{{ $teacher->name }}</td>
            </tr>
            <tr>
                <th>Email:</th>
                <td>{{ $teacher->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Employee Number:</th>
                <td>{{ $teacher->employee_number }}</td>
            </tr>
            <tr>
                <th>Subject Code:</th>
                <td>{{ $teacher->subject->subject_code ?? '-' }}</td>
            </tr>
            <tr>
                <th>Subject Name:</th>
                <td>{{ $teacher->subject->subject_name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Gender:</th>
                <td>{{ $teacher->gender }}</td>
            </tr>
            <tr>
                <th>Photo</th>
                <td>
                    <img src="{{ asset('storage/photos/teachers/' . $teacher->photo) }}" 
                        width="100"
                        alt="{{ $teacher->name }}">
                </td>
            </tr>
        </table>
    </div>
</div>

@endsection