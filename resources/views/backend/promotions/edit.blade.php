@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Student Promotion</h5>

    <form action="{{ route('promotions.update', $promotion->id) }}" method="POST">
        @method('PUT')
        @csrf

        <!-- Student Select -->
        <div class="form-group mb-3">
            <label for="student_id">Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ $promotion->student_id == $student->id ? 'selected' : '' }}>
                        {{ $student->first_name }} {{ $student->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- From Class -->
        <div class="form-group mb-3">
            <label for="from_class_batch_id">From Class</label>
            <select name="from_class_batch_id" class="form-control" required>
             <option value="">-- Select Class --</option>
             @foreach($batches as $batch)
               <option value="{{ $batch->id }}" {{ $promotion->from_class_batch_id == $batch->id ? 'selected' : '' }}>
                  {{ $batch->name }}
                </option>
            @endforeach
             </select>
        </div>

       <!-- To Class -->
       <div class="form-group mb-3">
            <label for="to_class_batch_id">To Class</label>
                <select name="to_class_batch_id" class="form-control" required>
                <option value="">-- Select Class --</option>
                @foreach($batches as $batch)
                <option value="{{ $batch->id }}" {{ $promotion->to_class_batch_id == $batch->id ? 'selected' : '' }}>
                {{ $batch->name }}
                </option>
                @endforeach
                </select>
        </div>

        <!-- Promotion Date -->
        <div class="form-group mb-3">
            <label for="promotion_date">Promotion Date</label>
            <input type="date" name="promotion_date" class="form-control" value="{{ $promotion->promotion_date }}" required>
        </div>

        <!-- Remarks -->
        <div class="form-group mb-3">
            <label for="remarks">Remarks</label>
            <textarea name="remarks" class="form-control">{{ $promotion->remarks }}</textarea>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-success">Save</button>
    </form>
  </div>
 </div>
</div>
@endsection
