@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Data Guru</h3>
        <div class="card-tools">
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('teachers.create') }}" class="btn btn-primary">
                Tambah Guru
            </a>

            <a href="{{ route('teachers.export-pdf') }}" 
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

        <table id="teachers-table" class="table table-bordered"
            style="border:1px solid black; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Employee Number</th>
                    <th>Subject</th>
                    <th>Gender</th>
                    <th>Photo</th>
                    @if(auth()->user()->role === 'admin')
                    <th>Action</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($teachers as $teacher)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->user->email ?? '-'}}</td>
                    <td>{{ $teacher->employee_number }}</td>
                    <td>{{ $teacher->subject->subject_name ?? '-'}}</td>
                    <td>
                        @if ($teacher->gender === 'male')
                                <span class="badge bg-primary">Male</span>
                            @else
                                <span class="badge bg-danger">Female</span>
                            @endif
                    
                    </td>
                    <td>
                        @if ($teacher->photo)
                            <img src="{{ asset('storage/photos/teachers/' . $teacher->photo) }}" 
                            alt="{{ $teacher->name }}" 
                            style="width: 50px;">
                        @else
                            No Image
                        @endif

                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td>
                        <!-- Edit -->
                        <a href="{{ route('teachers.edit', $teacher->id) }}" 
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <!-- Delete -->
                        <form action="{{ route('teachers.destroy', $teacher->id) }}" 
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
                        @endif
                    </td>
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
    $("#teachers-table").DataTable();
});
</script>
@endsection