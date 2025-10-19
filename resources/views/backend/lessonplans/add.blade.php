@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add Lesson Plan</h5>

      <form action="{{ route('lessonplans.create') }}" method="POST">
        @csrf

        <!-- Subject -->
        <div class="mb-3">
          <label for="subject_id" class="form-label">Subject</label>
          <select name="subject_id" id="subject_id" class="form-control" required>
            <option value="">-- Select Subject --</option>
            @foreach($subjects as $subject)
              <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
          </select>
          @error('subject_id')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Syllabus -->
        <div class="mb-3">
          <label for="syllabus_id" class="form-label">Syllabus</label>
          <select name="syllabus_id" id="syllabus_id" class="form-control" required>
            <option value="">-- Select Syllabus --</option>
            @foreach($syllabuses as $syllabus)
              <option value="{{ $syllabus->id }}">{{ $syllabus->title }}</option>
            @endforeach
          </select>
          @error('syllabus_id')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Title -->
        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
          @error('title')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Content -->
        <div class="mb-3">
          <label for="content" class="form-label">Content</label>
          <textarea name="content" id="content" rows="5" class="form-control" required>{{ old('content') }}</textarea>
          @error('content')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Save Button -->
        <div>
          <button type="submit" class="btn btn-success">Save</button>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
