@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

        <h5 class="card-title fw-semibold mb-4">Attendance Records</h5>
        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('attendance.create') }}" class="btn btn-primary mb-3">Mark Attendance</a>
        </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Method</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->student->first_name }} {{ $attendance->student->last_name }}</td>
                                <td>{{ $attendance->date }}</td>
                                <td>
                                    @if($attendance->status == 'Present')
                                        <span class="badge bg-success">Present</span>
                                    @elseif($attendance->status == 'Absent')
                                        <span class="badge bg-danger">Absent</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $attendance->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $attendance->method ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    
                                    <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No attendance records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
