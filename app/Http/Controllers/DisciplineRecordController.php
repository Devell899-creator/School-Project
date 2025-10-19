<?php

namespace App\Http\Controllers;

use App\Models\DisciplineRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class DisciplineRecordController extends Controller
{
    public function index()
    {
        $records = DisciplineRecord::with('student')->get();
        return view('backend.discipline.index', compact('records'));
    }

    public function create()
    {
        $students = Student::all();
        return view('backend.discipline.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'violation_type' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        DisciplineRecord::create($request->all());

        return redirect()->route('discipline.index')->with('success', 'Discipline record added successfully!');
    }

     public function edit($id)
    {
        $record = DisciplineRecord::findOrFail($id);
        $students = Student::all();

        return view('backend.discipline.edit', compact('record', 'students'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'violation_type' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $record = DisciplineRecord::findOrFail($id);
        $record->update($request->all());

        return redirect()->route('discipline.index')->with('success', 'Discipline record updated successfully!');
    }

    public function destroy($id)
    {
        $record = DisciplineRecord::findOrFail($id);
        $record->delete();

        return redirect()->route('discipline.index')->with('success', 'Discipline record deleted successfully!');
    }
}
