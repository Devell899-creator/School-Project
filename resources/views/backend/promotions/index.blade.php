@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Student Promotions</h5>

    <div class="mb-3 d-flex justify-content-end">
       <a href="{{ route('promotions.create') }}" class="btn btn-primary mb-3">Promote Student</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student</th>
                <th>From Class</th>
                <th>To Class</th>
                <th>Date</th>
                <th>Remarks</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($promotions as $promotion)
            <tr>
                <td>{{ $promotion->student->first_name }} {{ $promotion->student->last_name }}</td>
                <td>{{ $promotion->fromBatch->name }}</td>
                <td>{{ $promotion->toBatch->name }}</td>
                <td>{{ $promotion->promotion_date }}</td>
                <td>{{ $promotion->remarks }}</td>
                <td>
                    
                    <a href="{{ route('promotions.edit', $promotion->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('promotions.destroy', $promotion->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
  </div>
 </div>
</div>
@endsection
