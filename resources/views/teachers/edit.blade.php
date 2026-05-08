@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Edit Guru</h3>
    </div>

    <!-- Body -->
    <div class="card-body">
        @include('forms.teacher-form', [
            'action' => route('teachers.update', $teacher->id),
            'teacher' => $teacher,
            'method' => 'PUT',
            'buttonText' => 'Update'
        ])
    </div>
</div>
@endsection