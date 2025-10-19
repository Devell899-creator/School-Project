<?php

namespace App\Http\Controllers;

use App\Models\ClassBatch;
use App\Models\Course;
use Illuminate\Http\Request;

class ClassBatchController extends Controller
{
     public function index()
    {
        $batches = ClassBatch::with('course')->get();
        return view('backend.batches.index', compact('batches'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('backend.batches.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'year' => 'required|digits:4',
            'semester' => 'required',
            'course_id' => 'required|exists:courses,id',
        ]);

         ClassBatch::create($request->all());
        return redirect()->route('batches.index')->with('success', 'Class Batch created successfully.');
    }

    public function edit($id)
    {
        $batch = ClassBatch::findOrFail($id);
        $courses = Course::all();
        return view('backend.batches.edit', compact('batch', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'year' => 'required|digits:4',
            'semester' => 'required',
            'course_id' => 'required|exists:courses,id',
        ]);

        $batch = ClassBatch::findOrFail($id);
        $batch->update($request->all());

        return redirect()->route('batches.index')->with('success', 'Class Batch updated successfully.');
    }

    public function destroy($id)
    {
        $batch = ClassBatch::findOrFail($id);
        $batch->delete();

        return redirect()->route('batches.index')->with('success', 'Class Batch deleted successfully.');
    }
}
