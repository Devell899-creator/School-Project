@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Edit Fee Category</h5>

    <form action="{{ route('fee-categories.update', $feeCategory->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name">Category Name</label>
        <input type="text" name="name" id="name" value="{{ $feeCategory->name }}" class="form-control">
    </div>

    <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
   </form>
  </div>
 </div>
</div>
@endsection