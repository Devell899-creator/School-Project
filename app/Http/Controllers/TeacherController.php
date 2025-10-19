<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\ClassBatch;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('batches')->get();
        return view('backend.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $batches = ClassBatch::all();
        return view('backend.teachers.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string',
            'qualification' => 'nullable|string',
            'designation' => 'nullable|string',
            'specialization' => 'nullable|string',
            'batch_ids' => 'nullable|array',
        ]);

        $teacher = Teacher::create($request->only([
            'name', 'email', 'phone', 'qualification', 'designation', 'specialization'
        ]));

        if ($request->batch_ids) {
            $teacher->batches()->attach($request->batch_ids);
        }

        return redirect()->route('teachers.index')->with('success', 'Teacher added successfully!');
    }

    public function edit($id)
    {
        $teacher = Teacher::with('batches')->findOrFail($id);
        $batches = ClassBatch::all();
        return view('backend.teachers.edit', compact('teacher', 'batches'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'nullable|string',
            'qualification' => 'nullable|string',
            'designation' => 'nullable|string',
            'specialization' => 'nullable|string',
            'batch_ids' => 'nullable|array',
        ]);

        $teacher->update($request->only([
            'name', 'email', 'phone', 'qualification', 'designation', 'specialization'
        ]));

        $teacher->batches()->sync($request->batch_ids ?? []);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully!');
    }
}
