@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Edit Siswa</h3>
    </div>

    <!-- Body -->
    <div class="card-body">
        @include('forms.student-form', [
            'action' => route('students.update', $student->id),
            'student' => $student,
            'method' => 'PUT',
            'buttonText' => 'Update'
        ])
    </div>
</div>
@endsection