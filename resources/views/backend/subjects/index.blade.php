@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Subjects</h5>

      <!-- Add Subject Button aligned to the right -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('subjects.create') }}" class="btn btn-primary">Add Subject</a>
      </div>

      <!-- Subjects Table -->
      <div class="card">
        <div class="card-body p-4">

          @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th scope="col">Subject</th>
                <th scope="col">Code</th>
                <th scope="col">Course</th>
                <th scope="col" class="text-center" width="180px">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($subjects as $subject)
              <tr>
                <td>{{ $subject->name }}</td>
                <td>{{ $subject->code }}</td>
                <td>{{ $subject->course->name }}</td>
                <td class="text-center">
                  <a href="{{ route('subjects.edit', $subject->id) }}" 
                     class="btn btn-sm btn-warning text-dark fw-medium">Edit</a>

                  <form action="{{ route('subjects.destroy', $subject->id) }}" 
                        method="POST" 
                        style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-sm btn-danger text-light fw-medium"
                                onclick="return confirm('Are you sure you want to delete this subject?');">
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
