<?php

namespace App\Http\Controllers;

use App\Models\Syllabuses;
use App\Models\Subject;
use Illuminate\Http\Request;

class SyllabusController extends Controller
{
    public function index()
    {
        $syllabuses = Syllabuses::with('subject')->get();
        return view('backend.syllabuses.index', compact('syllabuses'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('backend.syllabuses.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'description' => 'required|string',
        ]);

        Syllabuses::create($request->all());

        return redirect()->route('syllabuses.index')->with('success', 'Syllabus created successfully.');
    }

    public function edit($id)
    {
        $syllabus = Syllabuses::findOrFail($id);
        $subjects = Subject::all();
        return view('backend.syllabuses.edit', compact('syllabus','subjects'));
    }

    public function update(Request $request, $id)
    {
        $syllabus = Syllabuses::findOrFail($id);

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'description' => 'required|string',
        ]);

        $syllabus->update($request->all());

        return redirect()->route('syllabuses.index')->with('success', 'Syllabus updated successfully.');
    }

    public function destroy($id)
    {
        $syllabus = Syllabuses::findOrFail($id);
        $syllabus->delete();
        
        return redirect()->route('syllabuses.index')->with('success', 'Syllabus deleted successfully.');
    }
}
