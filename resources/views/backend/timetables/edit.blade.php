@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Timetable</h5>

    <form action="{{ route('timetables.update', $timetable->id) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="mb-3">
            <label>Class/Batch</label>
            <select name="class_batch_id" class="form-control" required>
                @foreach($classBatches as $batch)
                    <option value="{{ $batch->id }}" {{ $timetable->class_batch_id == $batch->id ? 'selected' : '' }}>
                        {{ $batch->name }} ({{ $batch->year }} - {{ $batch->semester }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $timetable->subject_id == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }} ({{ $subject->code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Day</label>
            <select name="day" class="form-control" required>
                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                    <option value="{{ $day }}" {{ $timetable->day == $day ? 'selected' : '' }}>{{ $day }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" value="{{ $timetable->start_time }}" required>
        </div>

        <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" value="{{ $timetable->end_time }}" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div>
@endsection
