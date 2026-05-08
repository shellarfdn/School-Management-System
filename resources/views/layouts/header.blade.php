<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        
        <!-- Left Navbar -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="fa-solid fa-list"></i>
                </a>
            </li>

        </ul>

        <!-- Right Navbar -->
        <ul class="navbar-nav ml-auto">
            
            @php
                $user = Auth::user();

                // default
                $photo = 'admin-lte/dist/assets/img/user2-160x160.jpg';

                if ($user) {
                    if ($user->role === 'student') {
                        if ($user->student && $user->student->photo) {
                            $photo = 'storage/photos/students/' . $user->student->photo;
                        }
                    } elseif ($user->role === 'teacher') {
                        if ($user->teacher && $user->teacher->photo) {
                            $photo = 'storage/photos/teachers/' . $user->teacher->photo;
                        }
                    } elseif ($user->role === 'admin') {
                        // admin pakai default AdminLTE
                        $photo = 'admin-lte/dist/assets/img/user2-160x160.jpg';
                    }
                }
            @endphp

            <li class="nav-item dropdown user-menu">
                <a href="#" 
                    class="nav-link dropdown-toggle" 
                    data-bs-toggle="dropdown"
                    role="button">

                    <img src="{{ asset($photo) }}"
                        class="user-image rounded-circle shadow" 
                        alt="User Image"
                        style="width: 36px; height: 36px;">

                    <span class="d-none d-md-inline fs-6">
                        {{ Auth::user()->name ?? 'Guest' }}
                    </span>
                </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2 "></i> 
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </ul>
    </div>
</nav>