@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Lesson Plans</h5>

      <!-- Add Button -->
     <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('lessonplans.create') }}" class="btn btn-primary mb-3">Add Lesson Plan</a>
     </div>  
     
      <!-- Success Alert -->
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <!-- Table -->
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Subject</th>
              <th>Syllabus</th>
              <th>Title</th>
              <th>Content</th>
              <th width="200px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($lessonPlans as $plan)
              <tr>
                <td>{{ $plan->id }}</td>
                <td>{{ $plan->subject->name }}</td>
                <td>{{ $plan->syllabus->title ?? 'N/A' }}</td>
                <td>{{ $plan->title }}</td>
                <td>{{ Str::limit($plan->content, 50) }}</td>
                <td>
                  <a href="{{ route('lessonplans.edit', $plan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('lessonplans.destroy', $plan->id) }}" method="POST" style="display:inline-block;">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this lesson plan?')">Delete</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
@endsection
