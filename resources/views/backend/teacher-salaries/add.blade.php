@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Teacher Salary</h5>

    <form action="{{ route('teacher-salaries.create') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="teacher_id" class="form-label">Teacher</label>
            <select name="teacher_id" id="teacher_id" class="form-control" required>
                <option value="">Select Teacher</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="basic_salary" class="form-label">Basic Salary</label>
            <input type="number" name="basic_salary" id="basic_salary" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="allowances" class="form-label">Allowances</label>
            <input type="number" name="allowances" id="allowances" class="form-control">
        </div>

        <div class="mb-3">
            <label for="deductions" class="form-label">Deductions</label>
            <input type="number" name="deductions" id="deductions" class="form-control">
        </div>

        <div class="mb-3">
            <label for="payment_date" class="form-label">Payment Date</label>
            <input type="date" name="payment_date" id="payment_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save Salary</button>
    </form>
  </div>
 </div>
</div>
@endsection
