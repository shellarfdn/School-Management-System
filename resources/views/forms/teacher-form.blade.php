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
               value="{{ old('name', $teacher->name ?? '') }}" 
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
               value="{{ old('email', $teacher->user->email ?? '') }}" 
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


    <!-- Employee Number -->
    <div class="form-group">
        <label for="employee_number">Employee Number:</label>
        <input type="text" 
               id="employee_number" 
               name="employee_number" 
               value="{{ old('employee_number', $teacher->employee_number ?? '') }}" 
               class="form-control">

        @error('employee_number')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Subject -->
    <div class="form-group">
        <label for="subject_id">Subject:</label>
        <select id="subject_id" name="subject_id" class="form-control">
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}"
                    {{ old('subject_id', $teacher->subject_id ?? '') == $subject->id ? 'selected' : '' }}>
                    {{ $subject->subject_name }}
                </option>
            @endforeach
        </select>
        @error('subject_id')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>


    <!-- Gender -->
    <div class="form-group">
        <label for="gender">Gender:</label>
        <select name="gender" id="gender" class="form-control">
            <option value="male"
                {{ old('gender', $teacher->gender ?? '') == 'male' ? 'selected' : '' }} >
                Male
            </option>

            <option value="female"
                {{ old('gender', $teacher->gender ?? '') == 'female' ? 'selected' : '' }} >
                Female
            </option> 
        </select>

        @error('gender')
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
        @if (isset($teacher) && $teacher->photo)
            <img src="{{ asset('storage/photos/teachers/' . $teacher->photo) }}" 
                 alt="{{ $teacher->name }}" 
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