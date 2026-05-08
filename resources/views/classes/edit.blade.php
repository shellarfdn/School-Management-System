@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class= "m-0">Edit Kelas</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('classes.update', $class->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="class_name">Nama Kelas:</label>
                <input  type="text" 
                        name="class_name" 
                        class="form-control" 
                        id="class_name" 
                        value ="{{ $class->class_name }}"
                        required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                Update
            </button>
        </form>
    </div>
</div>
@endsection