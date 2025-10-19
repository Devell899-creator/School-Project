@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add New Timetable</h5>


          <form action="{{ route('timetables.create') }}" method="POST">
            @csrf

            <!-- Class/Batch -->
            <div class="mb-3">
              <label for="class_batch_id" class="form-label">Class/Batch</label>
              <select name="class_batch_id" id="class_batch_id" class="form-select" required>
                <option value="">-- Select Class/Batch --</option>
                @foreach($classBatches as $batch)
                  <option value="{{ $batch->id }}">
                    {{ $batch->name }} ({{ $batch->year }} - {{ $batch->semester }})
                  </option>
                @endforeach
              </select>
            </div>

            <!-- Subject -->
            <div class="mb-3">
              <label for="subject_id" class="form-label">Subject</label>
              <select name="subject_id" id="subject_id" class="form-select" required>
                <option value="">-- Select Subject --</option>
                @foreach($subjects as $subject)
                  <option value="{{ $subject->id }}">
                    {{ $subject->name }} ({{ $subject->code }})
                  </option>
                @endforeach
              </select>
            </div>

            <!-- Day -->
            <div class="mb-3">
              <label for="day" class="form-label">Day</label>
              <select name="day" id="day" class="form-select" required>
                <option value="">-- Select Day --</option>
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
                <option>Thursday</option>
                <option>Friday</option>
                <option>Saturday</option>
                <option>Sunday</option>
              </select>
            </div>

            <!-- Start Time -->
            <div class="mb-3">
              <label for="start_time" class="form-label">Start Time</label>
              <input type="time" name="start_time" id="start_time" class="form-control" required>
            </div>

            <!-- End Time -->
            <div class="mb-3">
              <label for="end_time" class="form-label">End Time</label>
              <input type="time" name="end_time" id="end_time" class="form-control" required>
            </div>

            <!-- Save Button -->
            <div>
              <button type="submit" class="btn btn-success">Save</button>
            </div>
          </form>

    </div>
  </div>
</div>
@endsection
