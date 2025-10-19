@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Leave Requests</h5>

      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('teacher-leaves.create') }}" class="btn btn-primary">Add Leave Request</a>
      </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Teacher</th>
                <th>Dates</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
                <tr>
                    <td>{{ $leave->teacher->name }}</td>
                    <td>{{ $leave->start_date }} to {{ $leave->end_date }}</td>
                    <td>{{ $leave->reason }}</td>
                    <td>
                        <span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </td>
                    <td>
                        @if($leave->status == 'pending')
                            <form action="{{ route('teacher-leaves.approve', $leave->id) }}" method="POST" style="display:inline-block;">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form action="{{ route('teacher-leaves.reject', $leave->id) }}" method="POST" style="display:inline-block;">
                                @csrf @method('PATCH')
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
   </div>
  </div>
</div>
@endsection
