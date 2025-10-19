@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Batch</h5>

          <form action="{{ route('batches.update', $batch->id) }}" method="POST">
            @method('PUT')
            @csrf

            <!-- Batch Name -->
            <div class="mb-3">
              <label for="name" class="form-label">Batch Name</label>
              <input type="text" name="name" id="name" 
                     value="{{ old('name', $batch->name) }}" 
                     class="form-control" placeholder="Enter Batch Name" required>
            </div>

            <!-- Year -->
            <div class="mb-3">
              <label for="year" class="form-label">Year</label>
              <input type="number" name="year" id="year" 
                     value="{{ old('year', $batch->year) }}" 
                     class="form-control" placeholder="Enter Year (e.g. 2025)" required>
            </div>

            <!-- Semester -->
            <div class="mb-3">
              <label for="semester" class="form-label">Semester</label>
              <input type="text" name="semester" id="semester" 
                     value="{{ old('semester', $batch->semester) }}" 
                     class="form-control" placeholder="Enter Semester (e.g. Fall)" required>
            </div>

            <!-- Course -->
            <div class="mb-3">
              <label for="course_id" class="form-label">Course</label>
              <select name="course_id" id="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                @foreach($courses as $course)
                  <option value="{{ $course->id }}" 
                          {{ $batch->course_id == $course->id ? 'selected' : '' }}>
                    {{ $course->name }}
                  </option>
                @endforeach
              </select>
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
