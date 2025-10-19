@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">

      <h5 class="card-title fw-semibold mb-4">Edit New Student</h5>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @method('PUT')
        @csrf

        <!-- First Name -->
        <div class="mb-3">
          <label for="first_name" class="form-label">First Name</label>
          <input type="text" name="first_name" id="first_name" 
                 value="{{ old('first_name') }}" class="form-control" required>
          @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Last Name -->
        <div class="mb-3">
          <label for="last_name" class="form-label">Last Name</label>
          <input type="text" name="last_name" id="last_name" 
                 value="{{ old('last_name') }}" class="form-control">
          @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" 
                 value="{{ old('email') }}" class="form-control" required>
          @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Phone -->
        <div class="mb-3">
          <label for="phone" class="form-label">Phone</label>
          <input type="text" name="phone" id="phone" 
                 value="{{ old('phone') }}" class="form-control">
          @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Date of Birth -->
        <div class="mb-3">
          <label for="dob" class="form-label">Date of Birth</label>
          <input type="date" name="dob" id="dob" 
                 value="{{ old('dob') }}" class="form-control">
          @error('dob') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Gender -->
        <div class="mb-3">
          <label for="gender" class="form-label">Gender</label>
          <select name="gender" id="gender" class="form-control">
            <option value="">Select</option>
            <option value="Male" {{ old('gender')=='Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender')=='Female' ? 'selected' : '' }}>Female</option>
          </select>
          @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Class Batch -->
        <div class="mb-3">
          <label for="class_batch_id" class="form-label">Class Batch</label>
          <select name="class_batch_id" id="class_batch_id" class="form-control" required>
            <option value="">Select Batch</option>
            @foreach($classBatches as $batch)
              <option value="{{ $batch->id }}" 
                      {{ old('class_batch_id')==$batch->id ? 'selected' : '' }}>
                {{ $batch->name }}
              </option>
            @endforeach
          </select>
          @error('class_batch_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Admission Date -->
        <div class="mb-3">
          <label for="admission_date" class="form-label">Admission Date</label>
          <input type="date" name="admission_date" id="admission_date" 
                 value="{{ old('admission_date') }}" class="form-control">
          @error('admission_date') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Registration Number -->
        <div class="mb-3">
          <label for="registration_number" class="form-label">Registration Number</label>
          <input type="text" name="registration_number" id="registration_number" 
                 value="{{ old('registration_number') }}" class="form-control" required>
          @error('registration_number') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Save Button -->
        <div>
          <button type="submit" class="btn btn-success">Save</button>
        </div>
    </form>
  </div>
 </div>
</div>
@endsection
