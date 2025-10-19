<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Subject;
use App\Models\ClassBatch;
use App\Models\Timetable;
use App\Models\Syllabuses;
use App\Models\LessonPlan;
use App\Models\DisciplineRecord;
use App\Models\StudentPromotion;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeacherLeave;
use App\Models\TeacherSalary;
use App\Models\Exam;
use App\Models\QuestionPaper;
use App\Models\GradingScale;
use App\Models\FeeCategory;
use App\Models\FeePayment;

class HomeController extends Controller
{
    public function index()
    {
        $courses    = Course::all();
        $subjects   = Subject::all();    
        $classes    = ClassBatch::all();
        $timetables = Timetable::all();  
        $syllabuses = Syllabuses::all();  
        $lessons    = LessonPlan::all();   
        $disciplines = DisciplineRecord::with('student')->get();
        $promotions   = StudentPromotion::with(['student','fromBatch','toBatch'])->get();
        $students     = Student::all();
        $student_attendance = Attendance::with('student')->get();
        $teachers = Teacher::all();
        $teacher_attendance = TeacherAttendance::with('teacher')->get();
        $teacher_leaves = TeacherLeave::with('teacher')->get();
        $teacher_salaries = TeacherSalary::with('teacher')->get();
        $exams = Exam::all();
        $question_papers = QuestionPaper::with('exam')->get();
        $grading_scales = GradingScale::all();
        $categories = FeeCategory::all();
        $payments = FeePayment::with(['student','category'])->get();


        return view('frontend.index', compact('courses','subjects','classes','timetables','syllabuses','lessons','disciplines','promotions','students','student_attendance','teachers','teacher_attendance','teacher_leaves','teacher_salaries','exams','grading_scales','question_papers','categories','payments'));
    }
}
