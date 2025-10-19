@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Add Grade</h5>

    <form action="{{ route('grading-scales.create') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Grade</label>
            <input type="text" name="grade" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Min Percentage</label>
            <input type="number" name="min_percentage" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Max Percentage</label>
            <input type="number" name="max_percentage" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Remarks</label>
            <input type="text" name="remarks" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div>
@endsection
