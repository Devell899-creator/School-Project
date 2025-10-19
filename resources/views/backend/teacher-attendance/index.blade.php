@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Teacher Attendance Records</h5>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('teacher-attendance.create') }}" class="btn btn-primary">Add Teacher Attendance</a>
      </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Teacher</th>
                <th>Date</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $attendance->teacher->name }}</td>
                    <td>{{ $attendance->date }}</td>
                    <td>
                        @if($attendance->status == 'present')
                            <span class="badge bg-success">Present</span>
                        @elseif($attendance->status == 'absent')
                            <span class="badge bg-danger">Absent</span>
                        @else
                            <span class="badge bg-warning text-dark">Leave</span>
                        @endif
                    </td>
                    <td>{{ $attendance->remarks ?? '-' }}</td>
                    <td>
                        <a href="{{ route('teacher-attendance.edit', $attendance->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('teacher-attendance.destroy', $attendance->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this record?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No attendance records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
  </div>
 </div>
</div>
@endsection
