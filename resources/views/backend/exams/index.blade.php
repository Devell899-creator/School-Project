@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Exam Scheduling</h5>

    <div class="mb-3 d-flex justify-content-end">
       <a href="{{ route('exams.create') }}" class="btn btn-primary mb-3">Schedule New Exam</a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Class/Batch</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Time</th>
                <th>Room</th>
                <th>Status</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exams as $exam)
            <tr>
                <td>{{ $exam->title }}</td>
                <td>{{ $exam->classBatch->name }}</td>
                <td>{{ $exam->subject }}</td>
                <td>{{ $exam->exam_date }}</td>
                <td>{{ $exam->start_time }} - {{ $exam->end_time }}</td>
                <td>{{ $exam->room ?? 'N/A' }}</td>
                <td>
                    <span class="badge 
                        @if($exam->status == 'scheduled') bg-warning 
                        @elseif($exam->status == 'completed') bg-success 
                        @else bg-danger @endif">
                        {{ ucfirst($exam->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('exams.edit', $exam->id) }}" class="btn btn-sm btn-info">Edit</a>
                    <form action="{{ route('exams.destroy', $exam->id) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this exam?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
