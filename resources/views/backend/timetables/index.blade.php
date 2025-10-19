@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card shadow">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title fw-semibold mb-0">Timetable List</h5>
        <a href="{{ route('timetables.create') }}" class="btn btn-primary">Add Timetable</a>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th scope="col">Class/Batch</th>
              <th scope="col">Subject</th>
              <th scope="col">Day</th>
              <th scope="col">Time</th>
              <th scope="col" class="text-center" width="180px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($timetables as $timetable)
              <tr>
                <td>{{ $timetable->classBatch->name }}</td>
                <td>{{ $timetable->subject->name }}</td>
                <td>{{ $timetable->day }}</td>
                <td>{{ $timetable->start_time }} - {{ $timetable->end_time }}</td>
                <td class="text-center">
                  <a href="{{ route('timetables.edit', $timetable->id) }}" 
                     class="btn btn-sm btn-warning text-dark fw-medium">Edit</a>

                  <form action="{{ route('timetables.destroy', $timetable->id) }}" 
                        method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button type="submit" 
                            class="btn btn-sm btn-danger text-light fw-medium"
                            onclick="return confirm('Are you sure you want to delete this timetable?')">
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
@endsection
