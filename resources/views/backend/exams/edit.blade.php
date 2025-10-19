@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Exam</h5>

    <form action="{{ route('exams.update', $exam->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Exam Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $exam->title) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Class/Batch</label>
            <select name="class_batch_id" class="form-control" required>
                <option value="">-- Select Batch --</option>
                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}" {{ $exam->class_batch_id == $batch->id ? 'selected' : '' }}>
                        {{ $batch->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" value="{{ old('subject', $exam->subject) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Exam Date</label>
            <input type="date" name="exam_date" class="form-control" value="{{ old('exam_date', $exam->exam_date) }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $exam->start_time) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $exam->end_time) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Room</label>
            <input type="text" name="room" class="form-control" value="{{ old('room', $exam->room) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="scheduled" {{ $exam->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="completed" {{ $exam->status == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="canceled" {{ $exam->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Exam</button>
    </form>
  </div>
 </div>
</div>
@endsection
