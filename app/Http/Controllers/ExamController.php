<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ClassBatch;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('classBatch')->latest()->get();
        return view('backend.exams.index', compact('exams'));
    }

    public function create()
    {
        $batches = ClassBatch::all();
        return view('backend.exams.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'class_batch_id' => 'required|exists:class_batches,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'subject' => 'required|string',
        ]);

        Exam::create($request->all());
        return redirect()->route('exams.index')->with('success', 'Exam scheduled successfully!');
    }

    public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        $batches = ClassBatch::all();
        return view('backend.exams.edit', compact('exam', 'batches'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'class_batch_id' => 'required|exists:class_batches,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'subject' => 'required|string',
            'status' => 'in:scheduled,completed,canceled'
        ]);

        $exam = Exam::findOrFail($id);
        $exam->update($request->all());

        return redirect()->route('exams.index')->with('success', 'Exam updated successfully!');
    }

    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'Exam deleted!');
    }

}
