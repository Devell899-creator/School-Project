@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Teacher Attendance</h5>

    <form action="{{ route('teacher-attendance.update', $attendance->id) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="mb-3">
            <label class="form-label">Teacher</label>
            <input type="text" class="form-control" value="{{ $attendance->teacher->name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="text" class="form-control" value="{{ $attendance->date }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>Present</option>
                <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>Absent</option>
                <option value="leave" {{ $attendance->status == 'leave' ? 'selected' : '' }}>Leave</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <input type="text" name="remarks" class="form-control" value="{{ $attendance->remarks }}">
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div>
@endsection
