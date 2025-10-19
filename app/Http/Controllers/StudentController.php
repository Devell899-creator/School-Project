<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassBatch;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('classBatch')->get();
        return view('backend.students.index', compact('students'));
    }

    public function create()
    {
        $classBatches = ClassBatch::all();
        return view('backend.students.create', compact('classBatches'));
    }

    public function store(Request $request)
    {
        $request->validate([
           'first_name' => 'required',
           'last_name' => 'nullable',
           'email' => 'required|email|unique:students,email',
           'phone' => 'nullable',
           'dob' => 'nullable|date',
           'gender' => 'nullable|string',
           'class_batch_id' => 'required|exists:class_batches,id',
           'admission_date' => 'nullable|date',
           'registration_number' => 'required|unique:students,registration_number',
    ]);

      Student::create($request->all());

      return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }


    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classBatches = ClassBatch::all();
        return view('backend.students.edit', compact('student','classBatches'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email|unique:students,email,'.$id,
            'class_batch_id' => 'required|exists:class_batches,id',
            'registration_number' => 'required|unique:students,registration_number,'.$id,
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    public function generateRollNumber($id)
    {
        $student = Student::findOrFail($id);

        $rollNumber = "BATCH" . $student->class_batch_id . "-" . str_pad($student->id, 4, '0', STR_PAD_LEFT);

        $student->roll_number = $rollNumber;
        $student->save();

        return redirect()->route('students.index')->with('success', 'Roll number generated!');
    }

}
