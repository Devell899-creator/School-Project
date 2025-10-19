@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Promote Student</h5>

    <form action="{{ route('promotions.create') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="student_id">Student</label>
            <select name="student_id" class="form-control" required>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="from_class_batch_id">From Class</label>
            <select name="from_class_batch_id" class="form-control" required>
                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="to_class_batch_id">To Class</label>
            <select name="to_class_batch_id" class="form-control" required>
                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="promotion_date">Promotion Date</label>
            <input type="date" name="promotion_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="remarks">Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Promote</button>
    </form>
  </div>
 </div>
</div>
@endsection
