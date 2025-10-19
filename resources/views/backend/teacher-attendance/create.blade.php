@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Mark Teacher Attendance</h5>

      <form action="{{ route('teacher-attendance.store') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="date" class="form-label">Date</label>
          <input type="date" id="date" name="date"
                 class="form-control"
                 value="{{ old('date', date('Y-m-d')) }}" required>
        </div>

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Teacher</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            @foreach($teachers as $teacher)
              <tr>
                <td>{{ $teacher->name }}</td>
                <td>
                  <select name="attendance[{{ $teacher->id }}]" class="form-select" required>
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                    <option value="leave">Leave</option>
                  </select>
                </td>
                <td>
                  <input type="text" name="remarks[{{ $teacher->id }}]" class="form-control" placeholder="Optional">
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <button type="submit" class="btn btn-success">Save Attendance</button>
      </form>
    </div>
  </div>
</div>
@endsection
