@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Question Papers</h5>

    <div class="mb-3 d-flex justify-content-end">
       <a href="{{ route('question-papers.create') }}" class="btn btn-primary mb-3">Upload Paper</a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Exam</th>
                <th>Title</th>
                <th>File</th>
                <th>Status</th>
                <th>Uploaded At</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($papers as $paper)
                <tr>
                    <td>{{ $paper->exam->title }}</td>
                    <td>{{ $paper->title }}</td>
                    <td><a href="{{ asset('storage/'.$paper->file_path) }}" target="_blank">View</a></td>
                    <td>
                        @if($paper->status == 'final')
                            <span class="badge bg-success">Final</span>
                        @else
                            <span class="badge bg-warning">Draft</span>
                        @endif
                    </td>
                    <td>{{ $paper->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('question-papers.edit', $paper->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('question-papers.destroy', $paper->id) }}" method="POST" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this paper?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
