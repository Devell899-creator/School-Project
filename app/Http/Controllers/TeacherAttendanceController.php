<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Illuminate\Http\Request;

class TeacherAttendanceController extends Controller
{

    public function index()
    {
        $attendances = TeacherAttendance::with('teacher')->latest()->get();
        return view('backend.teacher-attendance.index', compact('attendances'));
    }

    public function create()
    {
        $teachers = Teacher::all(); 
        return view('backend.teacher-attendance.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $teacherId => $status) {
            TeacherAttendance::updateOrCreate(
                ['teacher_id' => $teacherId, 'date' => $request->date],
                ['status' => $status, 'remarks' => $request->remarks[$teacherId] ?? null]
            );
        }

        return redirect()->route('teacher-attendance.index')->with('success', 'Teacher attendance saved successfully!');
    }

    public function edit($id)
    {
        $attendance = TeacherAttendance::findOrFail($id);
        $teachers = Teacher::all();

        return view('backend.teacher-attendance.edit', compact('attendance', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $attendance = TeacherAttendance::findOrFail($id);

        $request->validate([
            'status' => 'required|in:present,absent,leave',
            'remarks' => 'nullable|string|max:255',
        ]);

        $attendance->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('teacher-attendance.index')->with('success', 'Attendance updated successfully!');
    }

    public function destroy($id)
    {
        $attendance = TeacherAttendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('teacher-attendance.index')->with('success', 'Attendance record deleted!');
    }
}
