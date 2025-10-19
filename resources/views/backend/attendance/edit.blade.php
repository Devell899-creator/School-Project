@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            <h5 class="card-title fw-semibold mb-4">Mark Attendance</h5>

    <form action="{{ route('attendance.update', $attendance->id) }}" method="POST">
        @method('PUT')
        @csrf

        <!-- Student -->
                <div class="mb-3">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">-- Select Student --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }}</option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    @error('date')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Leave">Leave</option>
                    </select>
                    @error('status')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Method -->
                <div class="mb-3">
                    <label class="form-label">Method</label>
                    <select name="method" class="form-control" required>
                        <option value="Manual">Manual</option>
                        <option value="Biometric">Biometric</option>
                        <option value="RFID">RFID</option>
                    </select>
                    @error('method')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-success mt-3">Save</button>
            </form>
        </div>
     </div>
</div>  
@endsection
