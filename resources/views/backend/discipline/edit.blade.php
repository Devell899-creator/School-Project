@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Discipline Records</h5>

    <form action="{{ route('discipline.update', $record->id) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="form-group mb-2">
            <label>Student</label>
            <select name="student_id" class="form-control" required>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ $record->student_id == $student->id ? 'selected' : '' }}>
                        {{ $student->first_name }} {{ $student->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ $record->date }}" required>
        </div>

        <div class="form-group mb-2">
            <label>Type</label>
            <select name="violation_type" class="form-control" required>
                <option value="Warning" {{ $record->violation_type }}>Warning</option>
                <option value="Suspension" {{ $record->violation_type }}>Suspension</option>
                <option value="Detention" {{ $record->violation_type }}>Detention</option>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Remarks</label>
            <textarea name="remarks" class="form-control">{{ $record->remarks }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div>
@endsection
