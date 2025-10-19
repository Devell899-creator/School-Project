@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Question Paper</h5>

    <form action="{{ route('question-papers.update', $paper->id) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @csrf

        <div class="mb-3">
            <label class="form-label">Exam</label>
            <select name="exam_id" class="form-control" required>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ $paper->exam_id == $exam->id ? 'selected' : '' }}>
                        {{ $exam->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $paper->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">File (PDF/DOC)</label>
            <input type="file" name="file" class="form-control">
            <small>Current: <a href="{{ asset('storage/'.$paper->file_path) }}" target="_blank">View File</a></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Instructions</label>
            <textarea name="instructions" class="form-control">{{ $paper->instructions }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="draft" {{ $paper->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="final" {{ $paper->status == 'final' ? 'selected' : '' }}>Final</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Upload</button>
    </form>
  </div>
 </div>
</div>
@endsection
