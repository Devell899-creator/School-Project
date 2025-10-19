@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Course</h5>

      <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Course Name -->
        <div class="mb-3">
          <label for="name" class="form-label">Course Name</label>
          <input type="text" name="name" id="name" 
                 class="form-control" 
                 value="{{ old('name', $course->name) }}" 
                 placeholder="Enter Course Name" required>
        </div>

        <!-- Course Code -->
        <div class="mb-3">
          <label for="code" class="form-label">Course Code</label>
          <input type="text" name="code" id="code" 
                 class="form-control" 
                 value="{{ old('code', $course->code) }}" 
                 placeholder="Enter Course Code" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" id="description" rows="3" 
                    class="form-control" 
                    placeholder="Enter Description">{{ old('description', $course->description) }}</textarea>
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
