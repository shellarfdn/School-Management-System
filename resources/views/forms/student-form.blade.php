<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf

    @isset($method)
        @method($method)
    @endisset

    <!-- Name -->
    <div class="form-group">
        <label for="name">Nama:</label>
        <input type="text" 
               id="name" 
               name="name" 
               value="{{ old('name', $student->name ?? '') }}" 
               class="form-control">

        @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="text" 
               id="email" 
               name="email" 
               value="{{ old('email', $student->user->email ?? '') }}" 
               class="form-control">

        @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password"
               id="password"
               name="password"
               class="form-control">

        @error('password')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>


    <!-- Student Number -->
    <div class="form-group">
        <label for="student_number">Student Number:</label>
        <input type="text" 
               id="student_number" 
               name="student_number" 
               value="{{ old('student_number', $student->student_number ?? '') }}" 
               class="form-control">

        @error('student_number')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>


    <!-- Class -->
    <div class="form-group">
        <label for="class_id">Class:</label>
        <select id="class_id" name="class_id" class="form-control">
            @foreach ($classes as $class)
                <option value="{{ $class->id }}"
                    {{ old('class_id', $student->class_id ?? '') == $class->id ? 'selected' : '' }}>
                    {{ $class->class_name }}
                </option>
            @endforeach
        </select>
        @error('class_id')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Subject -->
    <div class="form-group">
        <label>Subjects:</label>
        <div class="dropdown">
            <button class="btn btn-light border w-100 text-start text-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Pilih Subjects
            </button>

            <div class="dropdown-menu w-100 p-3" style="max-height:200px; overflow-y:auto;">

                @foreach ($subjects as $subject)
                    <div class="form-check">

                        <input 
                            type="checkbox"
                            name="subjects[]"
                            value="{{ $subject->id }}"
                            id="subject{{ $subject->id }}"
                            class="form-check-input"

                            @if(
                                (isset($student) && $student->subjects->contains($subject->id))
                                || collect(old('subjects'))->contains($subject->id)
                            )
                                checked
                            @endif
                        >
                        <label class="form-check-label" for="subject{{ $subject->id }}">
                            {{ $subject->subject_name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        @error('subjects')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <!-- Gender -->
    <div class="form-group">
        <label for="gender">Gender:</label>
        <select name="gender" id="gender" class="form-control">
            <option value="male"
                {{ old('gender', $student->gender ?? '') == 'male' ? 'selected' : '' }} >
                Male
            </option>

            <option value="female"
                {{ old('gender', $student->gender ?? '') == 'female' ? 'selected' : '' }} >
                Female
            </option> 
        </select>

        @error('gender')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Date of Birth -->
    <div class="form-group">
        <label for="date_of_birth">Date of Birth:</label>
        <input type="date" 
               id="date_of_birth" 
               name="date_of_birth" 
               value="{{ old('date_of_birth', $student->date_of_birth ?? '') }}" 
               class="form-control">

        @error('date_of_birth')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Cover Image -->
    <div class="form-group">
        <label for="photo">Photo:</label>
        <input type="file" 
           id="photo" 
           name="photo" 
           class="form-control">
        <!-- Preview gambar -->
        @if (isset($student) && $student->photo)
            <img src="{{ asset('storage/photos/students/' . $student->photo) }}" 
                 alt="{{ $student->name }}" 
                 style="width: 100px;">
        @endif
        @error('photo')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <br>
    <!-- Submit -->
    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>
</form>
<script>
document.querySelectorAll('.dropdown-menu').forEach(menu => {
    menu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});
</script>