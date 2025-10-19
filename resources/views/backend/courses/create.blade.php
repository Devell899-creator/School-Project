@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Course</h5>

      <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Course Name -->
        <div class="mb-3">
          <label for="name" class="form-label">Course Name</label>
          <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <!-- Course Code -->
        <div class="mb-3">
          <label for="code" class="form-label">Course Code</label>
          <input type="text" name="code" id="code" class="form-control" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" id="description" rows="3" class="form-control"></textarea>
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
