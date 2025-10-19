@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Teacher Salary</h5>

    <form action="{{ route('teacher-salaries.update', $salary->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label for="teacher_id" class="form-label">Teacher</label>
            <select name="teacher_id" id="teacher_id" class="form-control" required>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $salary->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="basic_salary" class="form-label">Basic Salary</label>
            <input type="number" name="basic_salary" id="basic_salary" class="form-control" value="{{ $salary->basic_salary }}" required>
        </div>

        <div class="mb-3">
            <label for="allowances" class="form-label">Allowances</label>
            <input type="number" name="allowances" id="allowances" class="form-control" value="{{ $salary->allowances }}">
        </div>

        <div class="mb-3">
            <label for="deductions" class="form-label">Deductions</label>
            <input type="number" name="deductions" id="deductions" class="form-control" value="{{ $salary->deductions }}">
        </div>

        <div class="mb-3">
            <label for="payment_date" class="form-label">Payment Date</label>
            <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ $salary->payment_date }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="pending" {{ $salary->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ $salary->status == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Salary</button>
    </form>
  </div>
 </div>
</div>
@endsection
