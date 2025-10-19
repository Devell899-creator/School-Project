@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add New Batch</h5>

      <form action="{{ route('batches.create') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Batch Name -->
        <div class="mb-3">
          <label for="name" class="form-label">Batch Name</label>
          <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <!-- Year -->
        <div class="mb-3">
          <label for="year" class="form-label">Year</label>
          <input type="number" name="year" id="year" class="form-control" required>
        </div>

        <!-- Semester -->
        <div class="mb-3">
          <label for="semester" class="form-label">Semester</label>
          <input type="text" name="semester" id="semester" class="form-control" required>
        </div>

        <!-- Course -->
        <div class="mb-3">
          <label for="course_id" class="form-label">Course</label>
          <select name="course_id" id="course_id" class="form-select" required>
            <option value="">-- Select Course --</option>
            @foreach($courses as $course)
              <option value="{{ $course->id }}">{{ $course->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Submit Button -->
        <div>
          <button type="submit" class="btn btn-success">Save</button>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
