@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class= "m-0">Edit Subject</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Subject Code -->
            <div class="form-group">
                <label for="subject_code">Kode Subject:</label>
                <input  type="text" 
                        name="subject_code" 
                        class="form-control" 
                        id="subject_code" 
                        value ="{{ $subject->subject_code }}"
                        required>
            </div>


            <!-- Subject Name -->
            <div class="form-group">
                <label for="subject_name">Nama Subject:</label>
                <input  type="text" 
                        name="subject_name" 
                        class="form-control" 
                        id="subject_name" 
                        value ="{{ $subject->subject_name }}"
                        required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                Update
            </button>
        </form>
    </div>
</div>
@endsection