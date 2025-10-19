@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Syllabus List</h5>

      <!-- Add Button -->
      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('syllabuses.create') }}" class="btn btn-primary">Add Syllabus</a>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-body p-4">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>Description</th>
                <th class="text-center" width="180px">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($syllabuses as $syllabus)
                <tr>
                  <td>{{ $syllabus->id }}</td>
                  <td>{{ $syllabus->subject->name }}</td>
                  <td>{{ $syllabus->description }}</td>
                  <td class="text-center">
                    <a href="{{ route('syllabuses.edit', $syllabus->id) }}" 
                       class="btn btn-sm btn-warning text-dark fw-medium">Edit</a>

                    <form action="{{ route('syllabuses.destroy', $syllabus->id) }}" 
                          method="POST" 
                          style="display:inline-block;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" 
                              class="btn btn-sm btn-danger text-light fw-medium"
                              onclick="return confirm('Are you sure you want to delete this syllabus?')">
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
