@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Discipline Records</h5>

    <form action="{{ route('discipline.create') }}" method="POST">
        @csrf
        <div class="form-group mb-2">
            <label>Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Type</label>
            <select name="violation_type" class="form-control" required>
                <option value="Warning">Warning</option>
                <option value="Suspension">Suspension</option>
                <option value="Detention">Detention</option>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div> 
@endsection
