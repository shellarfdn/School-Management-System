@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Data Siswa</h3>

        <div class="card-tools">
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('students.create') }}" 
            class="btn btn-primary">
                Tambah Siswa
            </a>
     
            <a href="{{ route('students.export-pdf') }}" 
                target="_blank"
                class="btn btn-info text-dark">
                Export PDF
            </a>
            @endif
        </div>

    </div>

    <!-- Body -->
    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    
        <table id="students-table" class="table table-bordered" 
            style="border:1px solid black; border-collapse:collapse;">
            <thead class="text-center">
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
                    @if(auth()->user()->role === 'admin')
                    <th>Action</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $student)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->user->email ?? '-'}}</td>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->classRoom->class_name ?? '-'}}</td>
                    <td>
                        <ul class="mb-0 ps-3">
                            @foreach($student->subjects as $subject)
                            <li class="fs-6">
                                {{ $subject->subject_name }}
                            </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        @if ($student->gender === 'male')
                                <span class="badge bg-primary">Male</span>
                            @else
                                <span class="badge bg-danger">Female</span>
                            @endif
                    
                    </td>
                    <td>{{ $student->date_of_birth }}</td>
                    <td>
                        @if ($student->photo)
                            <img src="{{ asset('storage/photos/students/' . $student->photo) }}" 
                            alt="{{ $student->name }}" 
                            style="width: 50px;">
                        @else
                            No Image
                        @endif

                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td>
                        <!-- Edit -->
                        <a href="{{ route('students.edit', $student->id) }}" 
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <!-- Delete -->
                        <form action="{{ route('students.destroy', $student->id) }}" 
                              method="POST"
                              style ="display:inline;"
                              class = "delete-form"
                            >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const currentForm = this;

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah kamu ingin menghapus data ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                currentForm.submit();
            }
        });
    });
});
</script>
<script>
$(function() {
    $("#students-table").DataTable();
});
</script>
@endsection