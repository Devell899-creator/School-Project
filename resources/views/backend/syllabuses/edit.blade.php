@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Syllabus</h5>

      <form action="{{ route('syllabuses.update', $syllabus->id) }}" method="POST">
        @method('PUT')
        @csrf

        <!-- Subject Select -->
        <div class="mb-3">
          <label for="subject_id" class="form-label fw-semibold">Select Subject</label>
          <select name="subject_id" id="subject_id" class="form-control" required>
            @foreach($subjects as $subject)
              <option value="{{ $subject->id }}" {{ $syllabus->subject_id == $subject->id ? 'selected' : '' }}>
                {{ $subject->name }}
              </option>
            @endforeach
          </select>
          @error('subject_id')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label fw-semibold">Syllabus Description</label>
          <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $syllabus->description) }}</textarea>
          @error('description')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <!-- Save Button -->
        <div class="mb-3">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
