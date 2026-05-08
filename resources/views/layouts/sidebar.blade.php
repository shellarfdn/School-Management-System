<aside class="app-sidebar shadow" style="background-color: #0d352c;">

    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="./index.html" class="brand-link">
            <img src="{{ asset('img/library-svgrepo-com.png') }}" 
                 alt="Logo" 
                 class="brand-image opacity-75 shadow">
            <span class="brand-text fw-bold fs-4" style="color: #F2A93B;" >{{ config('app.name') }}</span>
        </a>
    </div>


    <!-- Sidebar -->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" >

            @if(auth()->check())
                <!-- Admin -->
                @if(auth()->user()->role === 'admin')

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-gauge" style="color: #e2febf;" ></i>
                            <p style="color: #e2febf;" >
                                Dashboard
                            </p>
                        </a>
                    </li>


                    <!-- Data Siswa -->
                    <li class="nav-item">
                        <a href="{{ route('students.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-user-graduate" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Siswa</p>
                        </a>
                    </li>


                    <!-- Data Guru -->
                    <li class="nav-item">
                        <a href="{{ route('teachers.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-chalkboard-teacher" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Guru</p>
                        </a>
                    </li>


                    <!-- Data Kelas -->
                    <li class="nav-item">
                        <a href="{{ route('classes.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-school" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Kelas</p>
                        </a>
                    </li>


                    <!-- Data Mata Pelajaran -->
                    <li class="nav-item">
                        <a href="{{ route('subjects.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-book-open" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Subject</p>
                        </a>
                    </li>
                @endif


                <!-- Teachers -->
                @if(auth()->user()->role === 'teacher')

                    <!-- Dashboard -->
                    <li class="nav-item ">
                        <a href="{{ route('teacher.dashboard') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-gauge" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">
                                Dashboard
                            </p>
                        </a>
                    </li>


                    <!-- Data Siswa -->
                    <li class="nav-item">
                        <a href="{{ route('teacher.students.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-user-graduate"style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Siswa</p>
                        </a>
                    </li>


                    <!-- Data Kelas -->
                    <li class="nav-item">
                        <a href="{{ route('teacher.classes.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-school" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Kelas</p>
                        </a>
                    </li>


                    <!-- Data Mata Pelajaran -->
                    <li class="nav-item">
                        <a href="{{ route('teacher.subjects.index') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-book-open" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Data Subject</p>
                        </a>
                    </li>

                    <!-- Teacher Profile -->
                    <li class="nav-item">
                        <a href="{{ route('teacher.profile') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-address-card" style="color: #e2febf;"></i></i>
                            <p style="color: #e2febf;">Teacher Profile</p>
                        </a>
                    </li>
                @endif
                

                <!-- Students -->
                 @if(auth()->user()->role === 'student')

                    <!-- Dashboard -->
                    <li class="nav-item ">
                        <a href="{{ route('student.dashboard') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-gauge" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">
                                Dashboard
                            </p>
                        </a>
                    </li>

                    <!-- Student Profile -->
                    <li class="nav-item">
                        <a href="{{ route('student.profile') }}" class="nav-link">
                            <i class="nav-icon fa-solid fa-address-card" style="color: #e2febf;"></i>
                            <p style="color: #e2febf;">Student Profile</p>
                        </a>
                    </li>
                @endif
            @endif
            </ul>
        </nav>
    </div>

</aside>