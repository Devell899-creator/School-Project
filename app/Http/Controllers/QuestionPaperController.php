<?php

namespace App\Http\Controllers;

use App\Models\QuestionPaper;
use App\Models\Exam;
use Illuminate\Http\Request;

class QuestionPaperController extends Controller
{
    public function index()
    {
        $papers = QuestionPaper::with('exam')->latest()->get();
        return view('backend.question-papers.index', compact('papers'));
    }

    public function create()
    {
        $exams = Exam::all();
        return view('backend.question-papers.create', compact('exams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'title'   => 'required|string|max:255',
            'file'    => 'required|mimes:pdf,doc,docx|max:2048',
            'instructions' => 'nullable|string',
        ]);

        $filePath = $request->file('file')->store('question-papers', 'public');

        QuestionPaper::create([
            'exam_id' => $request->exam_id,
            'title' => $request->title,
            'file_path' => $filePath,
            'instructions' => $request->instructions,
            'status' => 'draft',
        ]);

        return redirect()->route('question-papers.index')->with('success', 'Question paper uploaded!');
    }

    public function edit($id)
    {
        $paper = QuestionPaper::findOrFail($id);
        $exams = Exam::all();
        return view('backend.question-papers.edit', compact('paper', 'exams'));
    }

    public function update(Request $request, $id)
    {
        $paper = QuestionPaper::findOrFail($id);

        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'title'   => 'required|string|max:255',
            'file'    => 'required|mimes:pdf,doc,docx|max:2048',
            'instructions' => 'nullable|string',
            'status' => 'required|in:draft,final',
        ]);

        $data = $request->only(['exam_id', 'title', 'instructions', 'status']);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('question-papers', 'public');
        }

        $paper->update($data);

        return redirect()->route('question-papers.index')->with('success', 'Question paper updated!');
    }

    public function destroy($id)
    {
        $paper = QuestionPaper::findOrFail($id);
        $paper->delete();

        return back()->with('success', 'Question paper deleted.');
    }
    
}
