<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('student')->get();

        return view('backend.attendance.index', compact('attendances'));
    }

    public function create()
    {
        $students = Student::all();
        return view('backend.attendance.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:Present,Absent,Leave',
            'method' => 'required|in:Manual,Biometric,RFID',
        ]);

        Attendance::create($request->all());

        return redirect()->route('attendance.index')->with('success', 'Attendance added successfully!');
    }

    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        $students = Student::all();
        return view('backend.attendance.edit', compact('attendance', 'students'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Present,Absent,Leave',
            'method' => 'required|in:Manual,Biometric,RFID',
        ]);

        $attendance->update([
            'status' => $request->status,
            'method' => $request->method,
        ]);

        return redirect()->route('attendance.index')->with('success', 'Attendance updated successfully!');
    }

    public function destroy($id)
    {
        Attendance::findOrFail($id)->delete();

        return redirect()->route('attendance.index')->with('success', 'Attendance deleted successfully!');
    }

}
