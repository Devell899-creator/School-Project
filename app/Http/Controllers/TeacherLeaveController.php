<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherLeave;
use Illuminate\Http\Request;

class TeacherLeaveController extends Controller
{
    public function index()
    {
        $leaves = TeacherLeave::with('teacher')->latest()->get();
        return view('backend.teacher-leaves.index', compact('leaves'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('backend.teacher-leaves.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string',
        ]);

        TeacherLeave::create($request->all());

        return redirect()->route('teacher-leaves.index')->with('success', 'Leave request submitted!');
    }

    public function edit($id)
    {
        $leave = TeacherLeave::findOrFail($id);
        $teachers = Teacher::all();
        return view('backend.teacher-leaves.edit', compact('leave', 'teachers'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string',
            'status'     => 'in:pending,approved,rejected',
        ]);

        $leave = TeacherLeave::findOrFail($id);
        $leave->update($request->all());

        return redirect()->route('teacher-leaves.index')->with('success', 'Leave request updated successfully!');
    }

    public function destroy($id)
    {
        $leave = TeacherLeave::findOrFail($id);
        $leave->delete();

        return redirect()->route('teacher-leaves.index')->with('success', 'Leave request deleted!');
    }

    public function approve($id)
    {
        $leave = TeacherLeave::findOrFail($id);
        $leave->update(['status' => 'approved']);

        return back()->with('success', 'Leave approved.');
    }

    public function reject($id)
    {
        $leave = TeacherLeave::findOrFail($id);
        $leave->update(['status' => 'rejected']);

        return back()->with('success', 'Leave rejected.');
    }
}
