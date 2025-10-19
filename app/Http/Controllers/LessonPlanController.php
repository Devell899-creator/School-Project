<?php

namespace App\Http\Controllers;

use App\Models\LessonPlan;
use App\Models\Syllabuses;
use App\Models\Subject;
use Illuminate\Http\Request;

class LessonPlanController extends Controller
{
    public function index()
    {
        $lessonPlans = LessonPlan::with(['subject','syllabus'])->get();
        return view('backend.lessonplans.index', compact('lessonPlans'));
    }

    public function create()
    {
        $subjects = Subject::all();
        $syllabuses = Syllabuses::all();
        return view('backend.lessonplans.create', compact('subjects','syllabuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'syllabus_id' => 'required|exists:syllabuses,id',
            'title' => 'required',
            'content' => 'required',
        ]);

        LessonPlan::create($request->only(['subject_id','syllabus_id','title','content']));

        return redirect()->route('lessonplans.index')->with('success','Lesson Plan created successfully.');
    }

    public function edit($id)
    {
        $lessonPlan = LessonPlan::findOrFail($id);
        $subjects = Subject::all();
        $syllabuses = Syllabuses::all();

        return view('backend.lessonplans.edit', compact('lessonPlan','subjects','syllabuses'));
    }

    public function update(Request $request, $id)
    {
        $lessonPlan = LessonPlan::findOrFail($id);

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'syllabus_id' => 'required|exists:syllabuses,id',
            'title' => 'required',
            'content' => 'required',
        ]);

        $lessonPlan->update($request->only(['subject_id','syllabus_id','title','content']));

        return redirect()->route('lessonplans.index')->with('success','Lesson Plan updated successfully.');
    }

    public function destroy($id)
    {
        LessonPlan::findOrFail($id)->delete();
        return redirect()->route('lessonplans.index')->with('success','Lesson Plan deleted successfully.');
    }
}
