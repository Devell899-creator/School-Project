<?php

namespace App\Http\Controllers;

use App\Models\StudentPromotion;
use App\Models\Student;
use App\Models\ClassBatch;
use Illuminate\Http\Request;

class StudentPromotionController extends Controller
{
    public function index()
    {
        $promotions = StudentPromotion::with(['student', 'fromBatch', 'toBatch'])->get();
        return view('backend.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $students = Student::all();
        $batches = ClassBatch::all();
        return view('backend.promotions.create', compact('students', 'batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'from_class_batch_id' => 'required|exists:class_batches,id',
            'to_class_batch_id' => 'required|exists:class_batches,id|different:from_class_batch_id',
            'promotion_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        StudentPromotion::create($request->all());

        $student = Student::findOrFail($request->student_id);
        $student->class_batch_id = $request->to_class_batch_id;
        $student->save();

        return redirect()->route('promotions.index')->with('success', 'Student promoted successfully!');
    }

    public function edit($id)
    {
        $promotion = StudentPromotion::findOrFail($id);
        $students = Student::all();
        $batches = ClassBatch::all();

        return view('backend.promotions.edit', compact('promotion', 'students', 'batches'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'from_class_batch_id' => 'required|exists:class_batches,id',
            'to_class_batch_id' => 'required|exists:class_batches,id|different:from_class_batch_id',
            'promotion_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $promotion = StudentPromotion::findOrFail($id);
        $promotion->update($request->all());

        $student = Student::findOrFail($request->student_id);
        $student->class_batch_id = $request->to_class_batch_id;
        $student->save();

        return redirect()->route('promotions.index')->with('success', 'Promotion updated successfully!');
    }

    public function destroy($id)
    {
        $promotion = StudentPromotion::findOrFail($id);
        $promotion->delete();

        return redirect()->route('promotions.index')->with('success', 'Promotion record deleted.');
    }
}
