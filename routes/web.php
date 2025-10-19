<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassBatchController;
use App\Http\Controllers\TimeTableController;
use App\Http\Controllers\SyllabusController;
use App\Http\Controllers\LessonPlanController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DisciplineRecordController;
use App\Http\Controllers\StudentPromotionController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\TeacherLeaveController;
use App\Http\Controllers\TeacherSalaryController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\QuestionPaperController;
use App\Http\Controllers\GradingScaleController;
use App\Http\Controllers\FeeCategoryController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\FeeReportController;


Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');

Route::post('/courses/store', [CourseController::class, 'store'])->name('courses.store');

Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');

Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');

Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');

Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');

Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');

Route::get('/subjects/{id}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');

Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');

Route::put('/subjects/{id}', [SubjectController::class, 'update'])->name('subjects.update');

Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

Route::get('/batches', [ClassBatchController::class, 'index'])->name('batches.index');

Route::get('/batches/create', [ClassBatchController::class, 'create'])->name('batches.create');

Route::get('/batches/{id}/edit', [ClassBatchController::class, 'edit'])->name('batches.edit');

Route::post('/batches', [ClassBatchController::class, 'store'])->name('batches.store');

Route::put('/batches/{id}', [ClassBatchController::class, 'update'])->name('batches.update');

Route::delete('/batches/{id}', [ClassBatchController::class, 'destroy'])->name('batches.destroy');

Route::get('/timetables', [TimeTableController::class, 'index'])->name('timetables.index');

Route::get('/timetables/create', [TimeTableController::class, 'create'])->name('timetables.create');

Route::get('/timetables/{id}/edit', [TimeTableController::class, 'edit'])->name('timetables.edit');

Route::post('/timetables', [TimeTableController::class, 'store'])->name('timetables.store');

Route::put('/timetables/{id}', [TimeTableController::class, 'update'])->name('timetables.update');

Route::delete('/timetables/{id}', [TimeTableController::class, 'destroy'])->name('timetables.destroy');

Route::get('/syllabuses', [SyllabusController::class, 'index'])->name('syllabuses.index');

Route::get('/syllabuses/create', [SyllabusController::class, 'create'])->name('syllabuses.create');

Route::get('/syllabuses/{id}/edit', [SyllabusController::class, 'edit'])->name('syllabuses.edit');

Route::post('/syllabuses', [SyllabusController::class, 'store'])->name('syllabuses.store');

Route::put('/syllabuses/{id}', [SyllabusController::class, 'update'])->name('syllabuses.update');

Route::delete('/syllabuses/{id}', [SyllabusController::class, 'destroy'])->name('syllabuses.destroy');

Route::get('/lessonplans', [LessonPlanController::class, 'index'])->name('lessonplans.index');

Route::get('/lessonplans/create', [LessonPlanController::class, 'create'])->name('lessonplans.create');

Route::get('/lessonplans/{id}/edit', [LessonPlanController::class, 'edit'])->name('lessonplans.edit');

Route::post('/lessonplans', [LessonPlanController::class, 'store'])->name('lessonplans.store');

Route::put('/lessonplans/{id}', [LessonPlanController::class, 'update'])->name('lessonplans.update');

Route::delete('/lessonplans/{id}', [LessonPlanController::class, 'destroy'])->name('lessonplans.destroy');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');

Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');

Route::post('/students', [StudentController::class, 'store'])->name('students.store');

Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');

Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

Route::get('students/{id}/generate-roll', [StudentController::class, 'generateRollNumber'])->name('students.generateRoll');

Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');

Route::get('/attendance/{id}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');

Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

Route::put('/attendance/{id}', [AttendanceController::class, 'update'])->name('attendance.update');

Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

Route::get('/discipline', [DisciplineRecordController::class, 'index'])->name('discipline.index');

Route::get('/discipline/create', [DisciplineRecordController::class, 'create'])->name('discipline.create');

Route::get('/discipline/{id}/edit', [DisciplineRecordController::class, 'edit'])->name('discipline.edit');

Route::post('/discipline', [DisciplineRecordController::class, 'store'])->name('discipline.store');

Route::put('/discipline/{id}', [DisciplineRecordController::class, 'update'])->name('discipline.update');

Route::delete('/discipline/{id}', [DisciplineRecordController::class, 'destroy'])->name('discipline.destroy');

Route::get('/promotions', [StudentPromotionController::class, 'index'])->name('promotions.index');

Route::get('/promotions/create', [StudentPromotionController::class, 'create'])->name('promotions.create');

Route::get('/promotions/{id}/edit', [StudentPromotionController::class, 'edit'])->name('promotions.edit');

Route::post('/promotions', [StudentPromotionController::class, 'store'])->name('promotions.store');

Route::put('/promotions/{id}', [StudentPromotionController::class, 'update'])->name('promotions.update');

Route::delete('/promotions/{id}', [StudentPromotionController::class, 'destroy'])->name('promotions.destroy');

Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');

Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');

Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');

Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');

Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');

Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

Route::get('/teacher-attendance', [TeacherAttendanceController::class, 'index'])->name('teacher-attendance.index');

Route::get('/teacher-attendance/create', [TeacherAttendanceController::class, 'create'])->name('teacher-attendance.create');

Route::get('/teacher-attendance/{id}/edit', [TeacherAttendanceController::class, 'edit'])->name('teacher-attendance.edit');

Route::post('/teacher-attendance', [TeacherAttendanceController::class, 'store'])->name('teacher-attendance.store');

Route::put('/teacher-attendance/{id}', [TeacherAttendanceController::class, 'update'])->name('teacher-attendance.update');

Route::delete('/teacher-attendance/{id}', [TeacherAttendanceController::class, 'destroy'])->name('teacher-attendance.destroy');

Route::get('/teacher-leaves', [TeacherLeaveController::class, 'index'])->name('teacher-leaves.index');

Route::get('/teacher-leaves/create', [TeacherLeaveController::class, 'create'])->name('teacher-leaves.create');

Route::get('/teacher-leaves/{id}/edit', [TeacherLeaveController::class, 'edit'])->name('teacher-leaves.edit');

Route::post('/teacher-leaves', [TeacherLeaveController::class, 'store'])->name('teacher-leaves.store');

Route::put('/teacher-leaves/{id}', [TeacherLeaveController::class, 'update'])->name('teacher-leaves.update');

Route::delete('/teacher-leaves/{id}', [TeacherLeaveController::class, 'destroy'])->name('teacher-leaves.destroy');

Route::patch('teacher-leaves/{id}/approve', [TeacherLeaveController::class, 'approve'])->name('teacher-leaves.approve');

Route::patch('teacher-leaves/{id}/reject', [TeacherLeaveController::class, 'reject'])->name('teacher-leaves.reject');

Route::get('/teacher-salaries', [TeacherSalaryController::class, 'index'])->name('teacher-salaries.index');

Route::get('/teacher-salaries/create', [TeacherSalaryController::class, 'create'])->name('teacher-salaries.create');

Route::get('/teacher-salaries/{id}/edit', [TeacherSalaryController::class, 'edit'])->name('teacher-salaries.edit');

Route::post('/teacher-salaries', [TeacherSalaryController::class, 'store'])->name('teacher-salaries.store');

Route::put('/teacher-salaries/{id}', [TeacherSalaryController::class, 'update'])->name('teacher-salaries.update');

Route::delete('/teacher-salaries/{id}', [TeacherSalaryController::class, 'destroy'])->name('teacher-salaries.destroy');

Route::post('teacher-salaries/{id}/mark-paid', [TeacherSalaryController::class, 'markPaid'])->name('teacher-salaries.markPaid');

Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');

Route::get('/exams/create', [ExamController::class, 'create'])->name('exams.create');

Route::get('/exams/{id}/edit', [ExamController::class, 'edit'])->name('exams.edit');

Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');

Route::put('/exams/{id}', [ExamController::class, 'update'])->name('exams.update');

Route::delete('/exams/{id}', [ExamController::class, 'destroy'])->name('exams.destroy');

Route::get('/question-papers', [QuestionPaperController::class, 'index'])->name('question-papers.index');

Route::get('/question-papers/create', [QuestionPaperController::class, 'create'])->name('question-papers.create');

Route::get('/question-papers/{id}/edit', [QuestionPaperController::class, 'edit'])->name('question-papers.edit');

Route::post('/question-papers', [QuestionPaperController::class, 'store'])->name('question-papers.store');

Route::put('/question-papers/{id}', [QuestionPaperController::class, 'update'])->name('question-papers.update');

Route::delete('/question-papers/{id}', [QuestionPaperController::class, 'destroy'])->name('question-papers.destroy');

Route::get('/grading-scales', [GradingScaleController::class, 'index'])->name('grading-scales.index');

Route::get('/grading-scales/create', [GradingScaleController::class, 'create'])->name('grading-scales.create');

Route::get('/grading-scales/{id}/edit', [GradingScaleController::class, 'edit'])->name('grading-scales.edit');

Route::post('/grading-scales', [GradingScaleController::class, 'store'])->name('grading-scales.store');

Route::put('/grading-scales/{id}', [GradingScaleController::class, 'update'])->name('grading-scales.update');

Route::delete('/grading-scales/{id}', [GradingScaleController::class, 'destroy'])->name('grading-scales.destroy');

Route::get('/fee-categories', [FeeCategoryController::class, 'index'])->name('fee-categories.index');

Route::get('/fee-categories/create', [FeeCategoryController::class, 'create'])->name('fee-categories.create');

Route::get('/fee-categories/{id}/edit', [FeeCategoryController::class, 'edit'])->name('fee-categories.edit');

Route::post('/fee-categories', [FeeCategoryController::class, 'store'])->name('fee-categories.store');

Route::put('/fee-categories/{id}', [FeeCategoryController::class, 'update'])->name('fee-categories.update');

Route::delete('/fee-categories/{id}', [FeeCategoryController::class, 'destroy'])->name('fee-categories.destroy');

Route::get('/fee-payments', [FeePaymentController::class, 'index'])->name('fee-payments.index');

Route::get('/fee-payments/create', [FeePaymentController::class, 'create'])->name('fee-payments.create');

Route::get('/fee-payments/{id}/edit', [FeePaymentController::class, 'edit'])->name('fee-payments.edit');

Route::post('/fee-payments', [FeePaymentController::class, 'store'])->name('fee-payments.store');

Route::put('/fee-payments/{id}', [FeePaymentController::class, 'update'])->name('fee-payments.update');

Route::delete('/fee-payments/{id}', [FeePaymentController::class, 'destroy'])->name('fee-payments.destroy');
