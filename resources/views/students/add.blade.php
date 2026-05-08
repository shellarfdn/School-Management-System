@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Tambah Siswa</h3>
    </div>

    <!-- Body -->
    <div class="card-body">
        @include('forms.student-form', [
            'action' => route('students.store'),
            'buttonText' => 'Save'
        ])
    </div>
</div>
@endsection