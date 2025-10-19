@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Fee Categories</h5>

    <div class="mb-3 d-flex justify-content-end">
       <a href="{{ route('fee-categories.create') }}" class="btn btn-primary mb-3">Add Category</a>
    </div>

    @if(session('success')) 
    <div class="alert alert-success">{{ session('success') }}</div> 
    @endif

    <table class="table table-bordered">
        <thead><tr><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->description }}</td>
                <td>
                    <a href="{{ route('fee-categories.edit',$cat->id) }}" class="btn btn-sm btn-info">Edit</a>
                    <form action="{{ route('fee-categories.destroy',$cat->id) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
