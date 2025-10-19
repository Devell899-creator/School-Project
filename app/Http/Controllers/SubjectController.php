<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Course;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('course')->get();
        return view('backend.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('backend.subjects.create', compact('courses'));
    }

    public function edit($id)
    {
       $subject = Subject::findOrFail($id);
       $courses = Course::all();
       return view('backend.subjects.edit', compact('subject', 'courses'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required',
            'code' => 'required|unique:subjects',
        ]);

        Subject::create($request->only(['course_id', 'name', 'code']));
        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'course_id' => 'required|exists:courses,id',
        'name' => 'required',
        'code' => 'required|unique:subjects,code,'.$id,
    ]);

      $subject = Subject::findOrFail($id);
      $subject->update($request->only(['course_id', 'name', 'code']));

      return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
   }

   public function destroy($id)
   {
      $subject = Subject::findOrFail($id);
      $subject->delete();

      return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
   }

}
