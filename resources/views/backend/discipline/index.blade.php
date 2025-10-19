@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Discipline Records</h5>

      <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('discipline.create') }}" class="btn btn-primary mb-3">Add Record</a>
     </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student</th>
                <th>Date</th>
                <th>violation_type</th>
                <th>Remarks</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td>{{ $record->student->first_name }} {{ $record->student->last_name }}</td>
                <td>{{ $record->date }}</td>
                <td>{{ $record->violation_type }}</td>
                <td>{{ $record->remarks }}</td>
                <td>
                    <a href="{{ route('discipline.edit', $record->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('discipline.destroy', $record->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</button>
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
