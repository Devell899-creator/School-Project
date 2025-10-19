@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
    <h2 class="mb-3">Edit Subject</h2>

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="mb-3">
            <label for="course_id" class="form-label">Select Course</label>
            <select name="course_id" id="course_id" class="form-control">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $subject->course_id == $course->id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Subject Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $subject->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="code" class="form-label">Subject Code</label>
            <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $subject->code) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
   </div>
  </div>
</div>
@endsection
