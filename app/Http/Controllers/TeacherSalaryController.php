<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherSalary;
use Illuminate\Http\Request;

class TeacherSalaryController extends Controller
{
    public function index()
    {
        $salaries = TeacherSalary::with('teacher')->latest()->get();
        return view('backend.teacher-salaries.index', compact('salaries'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('backend.teacher-salaries.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id'   => 'required|exists:teachers,id',
            'basic_salary' => 'required|numeric',
            'allowances'   => 'nullable|numeric',
            'deductions'   => 'nullable|numeric',
            'payment_date' => 'required|date',
        ]);

        $net_salary = $request->basic_salary + ($request->allowances ?? 0) - ($request->deductions ?? 0);

        TeacherSalary::create([
            'teacher_id'   => $request->teacher_id,
            'basic_salary' => $request->basic_salary,
            'allowances'   => $request->allowances ?? 0,
            'deductions'   => $request->deductions ?? 0,
            'net_salary'   => $net_salary,
            'payment_date' => $request->payment_date,
            'status'       => 'pending',
        ]);

        return redirect()->route('teacher-salaries.index')->with('success', 'Salary record added!');
    }

    public function edit($id)
    {
        $salary = TeacherSalary::findOrFail($id);
        $teachers = Teacher::all();
        return view('backend.teacher-salaries.edit', compact('salary', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'teacher_id'   => 'required|exists:teachers,id',
            'basic_salary' => 'required|numeric',
            'allowances'   => 'nullable|numeric',
            'deductions'   => 'nullable|numeric',
            'payment_date' => 'required|date',
            'status'       => 'in:pending,paid',
        ]);

        $salary = TeacherSalary::findOrFail($id);
        $net_salary = $request->basic_salary + ($request->allowances ?? 0) - ($request->deductions ?? 0);

        $salary->update([
            'teacher_id'   => $request->teacher_id,
            'basic_salary' => $request->basic_salary,
            'allowances'   => $request->allowances ?? 0,
            'deductions'   => $request->deductions ?? 0,
            'net_salary'   => $net_salary,
            'payment_date' => $request->payment_date,
            'status'       => $request->status,
        ]);

        return redirect()->route('teacher-salaries.index')->with('success', 'Salary updated successfully!');
    }

    public function destroy($id)
    {
        TeacherSalary::findOrFail($id)->delete();
        return redirect()->route('teacher-salaries.index')->with('success', 'Salary record deleted!');
    }

    public function markPaid($id)
    {
        $salary = TeacherSalary::findOrFail($id);
        $salary->update(['status' => 'paid']);
        return back()->with('success', 'Salary marked as paid.');
    }
}
