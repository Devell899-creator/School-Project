@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Courses</h5>

      <!-- Add Course Button aligned to the right -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Add Course</a>
      </div>

      <!-- Courses Table -->
      <div class="card">
        <div class="card-body p-4">

          @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th scope="col">Course Name</th>
                <th scope="col">Code</th>
                <th scope="col">Description</th>
                <th scope="col" class="text-center" width="180px">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($courses as $course)
              <tr>
                <td>{{ $course->name }}</td>
                <td>{{ $course->code }}</td>
                <td>{{ $course->description }}</td>
                <td class="text-center">
                  <a href="{{ route('courses.edit', $course->id ) }}" 
                     class="btn btn-sm btn-warning text-dark fw-medium">Edit</a>

                  <form method="POST" 
                        action="{{ route('courses.destroy', $course->id) }}" 
                        style="display:inline-block;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" 
                              class="btn btn-sm btn-danger text-light fw-medium"
                              onclick="return confirm('Are you sure you want to delete this course?')">
                          Delete
                      </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
