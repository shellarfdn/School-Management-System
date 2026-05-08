@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Tambah Guru</h3>
    </div>

    <!-- Body -->
    <div class="card-body">
        @include('forms.teacher-form', [
            'action' => route('teachers.store'),
            'buttonText' => 'Save'
        ])
    </div>
</div>
@endsection