@extends('layouts.admin')

@section('content')
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <h3 class="m-0">Data Kelas</h3>
        <div class="card-tools">
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('classes.create') }}" class="btn btn-primary">
                Tambah Kelas
            </a>

            <a href="{{ route('classes.export-pdf') }}" 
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

        <table id="classes-table" class="table table-bordered"
            style="border:1px solid black; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kelas</th>
                    @if(auth()->user()->role === 'admin')
                    <th>Action</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($classes as $class)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $class->class_name }}</td>
                    @if(auth()->user()->role === 'admin')
                    <td>
                       
                        <!-- Edit -->
                        <a href="{{ route('classes.edit', $class->id) }}" 
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <!-- Delete -->
                        <form action="{{ route('classes.destroy', $class->id) }}" 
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
    $("#classes-table").DataTable();
});
</script>
@endsection