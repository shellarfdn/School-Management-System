@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class= "m-0">Tambah Kelas</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('classes.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="class_name">Nama Kelas:</label>
                <input type="text" name="class_name" class="form-control" id="class_name" required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                Save
            </button>
        </form>
    </div>
</div>
@endsection