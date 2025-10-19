<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\ClassBatch;
use App\Models\Subject;
use Illuminate\Http\Request;

class TimeTableController extends Controller
{
     public function index()
    {
        $timetables = Timetable::with(['classBatch','subject'])->get();
        return view('backend.timetables.index', compact('timetables'));
    }

    public function create()
    {
        $classBatches = ClassBatch::all();
        $subjects = Subject::all();
        return view('backend.timetables.create', compact('classBatches','subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_batch_id' => 'required|exists:class_batches,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        Timetable::create($request->all());

        return redirect()->route('timetables.index')->with('success', 'Timetable created successfully.');
    }

    public function edit($id)
    {
        $timetable = Timetable::findOrFail($id);
        $classBatches = ClassBatch::all();
        $subjects = Subject::all();

        return view('backend.timetables.edit', compact('timetable','classBatches','subjects'));
    }

    public function update(Request $request, $id)
    {
        $timetable = Timetable::findOrFail($id);

        $request->validate([
            'class_batch_id' => 'required|exists:class_batches,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $timetable->update($request->all());

        return redirect()->route('timetables.index')->with('success', 'Timetable updated successfully.');
    }

    public function destroy($id)
    {
        Timetable::findOrFail($id)->delete();
        return redirect()->route('timetables.index')->with('success', 'Timetable deleted successfully.');
    }
}
