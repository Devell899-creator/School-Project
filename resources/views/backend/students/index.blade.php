@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      
      <h5 class="card-title fw-semibold mb-4">Students List</h5>

      <!-- Add Student Button -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
      </div>

      <!-- Success Message -->
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <!-- Students Table -->
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Batch</th>
              <th>Reg No</th>
              <th>Admission Date</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($students as $key => $student)
              <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->classBatch->name ?? 'N/A' }}</td>
                <td>{{ $student->registration_number }}</td>
                <td>{{ $student->admission_date }}</td>
                <td class="text-center">
                  <!-- Edit -->
                  <a href="{{ route('students.edit', $student->id) }}" 
                     class="btn btn-sm btn-warning text-dark fw-medium">Edit</a>

                  <!-- Delete -->
                  <form action="{{ route('students.destroy', $student->id) }}" 
                        method="POST" 
                        style="display:inline-block;">
                      @csrf 
                      @method('DELETE')
                      <button type="submit" 
                              class="btn btn-sm btn-danger text-light fw-medium"
                              onclick="return confirm('Are you sure you want to delete this student?')">
                          Delete
                      </button>
                  </form>

                  <!-- Generate Roll -->
                  <a href="{{ route('students.generateRoll', $student->id) }}" 
                     class="btn btn-sm btn-info text-light fw-medium">Generate Roll</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
@endsection
