@extends('backend.layouts.app')
@section('section')
<div class="container-fluid mt-4">
  <div class="card shadow">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Class / Batch List</h5>

      <!-- Add Batch Button aligned to the right -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('batches.create') }}" class="btn btn-primary">Add Batch</a>
      </div>

      <!-- Success Message -->
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <!-- Batches Table -->
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th scope="col">Name</th>
              <th scope="col">Year</th>
              <th scope="col">Semester</th>
              <th scope="col">Course</th>
              <th scope="col" class="text-center" width="180px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($batches as $batch)
              <tr>
                <td>{{ $batch->name }}</td>
                <td>{{ $batch->year }}</td>
                <td>{{ $batch->semester }}</td>
                <td>{{ $batch->course->name }}</td>
                <td class="text-center">
                  <a href="{{ route('batches.edit', $batch->id) }}" 
                     class="btn btn-sm btn-warning text-dark fw-medium">Edit</a>

                  <form action="{{ route('batches.destroy', $batch->id) }}" 
                        method="POST" 
                        style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="btn btn-sm btn-danger text-light fw-medium"
                            onclick="return confirm('Are you sure you want to delete this batch?')">
                      Delete
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted">No batches found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
@endsection
