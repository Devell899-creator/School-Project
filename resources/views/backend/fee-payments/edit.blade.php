@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Fee Payment</h5>

    <form action="{{ route('fee-payments.update', $feePayment->id) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="mb-3">
            <label>Student</label>
            <select name="student_id" class="form-control">
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ $student->id == $feePayment->student_id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Fee Category</label>
            <select name="fee_category_id" class="form-control">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $feePayment->fee_category_id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Amount Paid</label>
            <input type="number" step="0.01" name="amount_paid" value="{{ $feePayment->amount_paid }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Payment Date</label>
            <input type="date" name="payment_date" value="{{ $feePayment->payment_date }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Payment Method</label>
            <input type="text" name="payment_method" value="{{ $feePayment->payment_method }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="paid" {{ $feePayment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ $feePayment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="partial" {{ $feePayment->status == 'partial' ? 'selected' : '' }}>Partial</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div>
@endsection
