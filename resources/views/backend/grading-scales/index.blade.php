@extends('backend.layouts.app')
@section('section')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Grading Scales</h5>

    <div class="mb-3 d-flex justify-content-end">       
      <a href="{{ route('grading-scales.create') }}" class="btn btn-primary mb-3">Add Grade</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Grade</th>
                <th>Percentage Range</th>
                <th>Remarks</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scales as $scale)
            <tr>
                <td>{{ $scale->grade }}</td>
                <td>{{ $scale->min_percentage }} - {{ $scale->max_percentage }}%</td>
                <td>{{ $scale->remarks }}</td>
                <td>
                    <a href="{{ route('grading-scales.edit',$scale->id) }}" class="btn btn-sm btn-info">Edit</a>
                    <form action="{{ route('grading-scales.destroy',$scale->id) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this grade?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
