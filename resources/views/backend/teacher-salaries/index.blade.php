@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Teacher Salaries</h5>

    <div class="mb-3 d-flex justify-content-end">
       <a href="{{ route('teacher-salaries.create') }}" class="btn btn-primary mb-3">Add Salary</a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Teacher</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
                <th>Status</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salaries as $salary)
                <tr>
                    <td>{{ $salary->teacher->name }}</td>
                    <td>{{ number_format($salary->basic_salary, 2) }}</td>
                    <td>{{ number_format($salary->allowances, 2) }}</td>
                    <td>{{ number_format($salary->deductions, 2) }}</td>
                    <td><strong>{{ number_format($salary->net_salary, 2) }}</strong></td>
                    <td>{{ $salary->payment_date }}</td>
                    <td>
                        @if($salary->status == 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('teacher-salaries.edit', $salary->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('teacher-salaries.destroy', $salary->id) }}" method="POST" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</button>
                        </form>
                        @if($salary->status == 'pending')
                            <form action="{{ route('teacher-salaries.markPaid', $salary->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Mark Paid</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
