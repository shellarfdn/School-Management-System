@extends('layouts.admin')

@section('content')

<br>
<h2 class="h3 mb4 text-gray-800 fs-3">
    <i class="fa-solid fa-gauge"></i>
    Dashboard
</h2>
<br>

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 position-relative">
            <div class="position-absolute top-0 start-0 h-100 border-start border-4 border-primary rounded-start"></div>
            <div class="card-body shadow">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase fw-bold fs-6  text-secondary small mb-1">
                            Siswa <br> (Students)</div>
                        <div class="h5 fw-bold text-dark">
                            <br>{{ $totalStudents }}
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px; height:60px; background-color: #EAEFEF ;">
                        <i class=" fa-solid fa-user-graduate fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 position-relative">
            <div class="position-absolute top-0 start-0 h-100 border-start border-4 border-danger rounded-start"></div>
            <div class="card-body shadow">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase fw-bold fs-6  text-secondary small mb-1">
                            Guru <br> (Teachers)</div>
                        <div class="h5 fw-bold text-dark">
                            <br>{{ $totalTeachers }}
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px; height:60px; background-color: #EAEFEF ;">
                        <i class=" fa-solid fa-chalkboard-teacher fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 position-relative">
            <div class="position-absolute top-0 start-0 h-100 border-start border-4 border-warning rounded-start"></div>
            <div class="card-body shadow">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase fw-bold fs-6  text-secondary small mb-1">
                            Kelas <br> (Classes)</div>
                        <div class="h5 fw-bold text-dark">
                            <br>{{ $totalClasses }}
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px; height:60px; background-color: #EAEFEF ;">
                        <i class=" fa-solid fa-school fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 position-relative">
            <div class="position-absolute top-0 start-0 h-100 border-start border-4 border-success rounded-start"></div>
            <div class="card-body shadow">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase fw-bold fs-6 text-secondary small mb-1">
                            Mata Pelajaran <br> (Subjects)</div>
                        <div class="h5 fw-bold text-dark">
                            <br>{{ $totalSubjects }}
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px; height:60px; background-color: #EAEFEF ;">
                        <i class=" fa-solid fa-book-open fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                {!! $chartSiswa->container() !!}
                <script src="{{ $chartSiswa->cdn() }}"></script>
                {{ $chartSiswa->script() }}
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                {!! $chartGuru->container() !!}
                <script src="{{ $chartGuru->cdn() }}"></script>
                {{ $chartGuru->script() }}
            </div>
        </div>
    </div>
</div>
@endsection