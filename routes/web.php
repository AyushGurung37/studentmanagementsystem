<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RoutineController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Login Selection Page
|--------------------------------------------------------------------------
|
| This page is always accessible, even if the user is authenticated.
| Role-based redirect is handled inside the controller for logged-in users.
|
*/
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

/*
|--------------------------------------------------------------------------
| Guest-only Routes
|--------------------------------------------------------------------------
*/
    // Admin Login
    Route::get('/login/admin', [AuthController::class, 'showAdminLogin'])
        ->name('login.form');
    Route::post('/login/admin', [AuthController::class, 'adminLogin'])
        ->name('admin.login');

    // Student Login
    Route::get('/login/student', [AuthController::class, 'showStudentLogin'])
        ->name('student.login.form');
    Route::post('/login/student', [AuthController::class, 'studentLogin'])
        ->name('student.login.post');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    
    // Student management routes
    Route::get('/students', [AdminController::class, 'allStudents'])
        ->name('admin.students.all');
    Route::get('/students/details/{id?}', [AdminController::class, 'studentDetails'])
        ->name('admin.students.details');
    Route::get('/students/admission', [AdminController::class, 'admissionForm'])
        ->name('admin.students.admission');
    Route::post('/students/store', [AdminController::class, 'storeStudent'])
        ->name('admin.students.store');
    Route::get('/students/{student}/edit', [AdminController::class, 'editStudent'])
        ->name('admin.students.edit');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])
        ->name('admin.students.update');
    Route::delete('/students/{student}', [AdminController::class, 'destroyStudent'])
        ->name('admin.students.destroy');

    Route::get('/subjects', [SubjectController::class, 'index'])
        ->name('admin.subjects');
    Route::get('/subjects/admission', [SubjectController::class, 'create'])
        ->name('admin.subjects.admission');
    Route::post('/subjects/store', [SubjectController::class, 'store'])
        ->name('admin.subjects.store');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])
        ->name('admin.subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])
        ->name('admin.subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])
        ->name('admin.subjects.destroy');

    // Class management routes
    Route::get('/classes', [SchoolClassController::class, 'index'])
        ->name('admin.classes');
    Route::get('/classes/create', [SchoolClassController::class, 'create'])
        ->name('admin.classes.create');
    Route::post('/classes', [SchoolClassController::class, 'store'])
        ->name('admin.classes.store');
    Route::get('/classes/{class}/show', [SchoolClassController::class, 'show'])
        ->name('admin.classes.show');
    Route::get('/classes/{class}/edit', [SchoolClassController::class, 'edit'])
        ->name('admin.classes.edit');
    Route::put('/classes/{class}', [SchoolClassController::class, 'update'])
        ->name('admin.classes.update');
    Route::delete('/classes/{class}', [SchoolClassController::class, 'destroy'])
        ->name('admin.classes.destroy');

    // Attendance management routes
    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('admin.attendance');
    Route::get('/attendance/daily', [AttendanceController::class, 'markDaily'])
        ->name('admin.attendance.daily');
    Route::get('/attendance/analytics', [AttendanceController::class, 'analytics'])
        ->name('admin.attendance.analytics');
    Route::post('/attendance/store', [AttendanceController::class, 'store'])
        ->name('admin.attendance.store');

    // Class-Subject management routes
    Route::get('/class-subjects', [ClassSubjectController::class, 'index'])
        ->name('admin.class-subjects');
    Route::post('/class-subjects/assign', [ClassSubjectController::class, 'assign'])
        ->name('admin.class-subjects.assign');
    Route::delete('/class-subjects/remove', [ClassSubjectController::class, 'remove'])
        ->name('admin.class-subjects.remove');
    Route::get('/class-subjects/get/{classId}', [ClassSubjectController::class, 'getClassSubjects'])
        ->name('admin.class-subjects.get');

    // Exam management routes
    Route::resource('exams', ExamController::class, ['as' => 'admin']);

    // Grade management routes
    Route::resource('grades', GradeController::class, ['as' => 'admin']);
    Route::get('/grades/subjects/{class}', [GradeController::class, 'getSubjectsByClass'])
        ->name('admin.grades.subjects');
    Route::get('/grades/students/{class}', [GradeController::class, 'getStudentsByClass'])
        ->name('admin.grades.students');
    Route::get('/grades/exams/{class}', [GradeController::class, 'getExamsByClass'])
        ->name('admin.grades.exams');

    // Message management routes
    Route::get('/messages', [MessageController::class, 'index'])
        ->name('admin.messages.index');
    Route::get('/messages/{message}', [MessageController::class, 'show'])
        ->name('admin.messages.show');
    Route::post('/messages/store', [MessageController::class, 'store'])
        ->name('admin.messages.store');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])
        ->name('admin.messages.destroy');

    // Routine management route
    Route::resource('routine', RoutineController::class, ['as' => 'admin']);
    Route::get('/routine/subjects/{class}', [RoutineController::class, 'getSubjectsByClass'])
        ->name('admin.routine.subjects');

    // Report management routes
    Route::get('/reports', [AdminController::class, 'reportsIndex'])
        ->name('admin.reports.index');
    Route::get('/reports/view', [AdminController::class, 'viewReports'])
        ->name('admin.reports.view');
    Route::get('/reports/generate', [AdminController::class, 'generateReport'])
        ->name('admin.reports.generate');
    Route::post('/reports/generate', [AdminController::class, 'processGenerateReport'])
        ->name('admin.reports.process');
    Route::get('/reports/class-data/{classId}', [AdminController::class, 'getClassData'])
        ->name('admin.reports.class-data');
    Route::get('/reports/details/{report_id}', [AdminController::class, 'reportDetails'])
        ->name('admin.reports.details');
    
    Route::delete('/reports/delete/{report_id}', [AdminController::class, 'deleteReport'])
        ->name('admin.reports.delete');

    // Payment management routes
    Route::get('/payments/assign', [AdminController::class, 'paymentsAssign'])
        ->name('admin.payments.assign');
    Route::post('/payments/assign', [AdminController::class, 'storePayment'])
        ->name('admin.payments.store');
    Route::get('/payments/list', [AdminController::class, 'paymentsList'])
        ->name('admin.payments.list');

    // Fee Structure CRUD routes
    Route::get('/fee-structure', [AdminController::class, 'feeStructureIndex'])
        ->name('admin.fee-structure.index');
    Route::get('/fee-structure/create', [AdminController::class, 'feeStructureCreate'])
        ->name('admin.fee-structure.create');
    Route::post('/fee-structure', [AdminController::class, 'feeStructureStore'])
        ->name('admin.fee-structure.store');
    Route::get('/fee-structure/{feeStructure}', [AdminController::class, 'feeStructureShow'])
        ->name('admin.fee-structure.show');
    Route::get('/fee-structure/{feeStructure}/edit', [AdminController::class, 'feeStructureEdit'])
        ->name('admin.fee-structure.edit');
    Route::put('/fee-structure/{feeStructure}', [AdminController::class, 'feeStructureUpdate'])
        ->name('admin.fee-structure.update');
    Route::delete('/fee-structure/{feeStructure}', [AdminController::class, 'feeStructureDestroy'])
        ->name('admin.fee-structure.destroy');
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {

    Route::get('/dashboard', [StudentController::class, 'dashboard'])
        ->name('student.dashboard');
    
    Route::get('/attendance', [StudentController::class, 'attendance'])
        ->name('student.attendance');
    
    Route::get('/attendance-data', [StudentController::class, 'getAttendanceData'])
        ->name('student.attendance.data');
    
    Route::get('/daily-attendance-data', [StudentController::class, 'getDailyAttendanceData'])
        ->name('student.daily.attendance.data');
    
    Route::get('/monthly-attendance-data', [StudentController::class, 'getMonthlyAttendanceData'])
        ->name('student.monthly.attendance.data');
    
    Route::get('/profile', [StudentController::class, 'profile'])
        ->name('student.profile');
    
    Route::get('/subjects', [StudentController::class, 'subjects'])
        ->name('student.subjects');
    
    Route::get('/grades', [StudentController::class, 'grades'])
        ->name('student.grades');
    
    Route::put('/profile', [StudentController::class, 'updateProfile'])
        ->name('student.profile.update');
    
    Route::get('/routine', [StudentController::class, 'routine'])
        ->name('student.routine');
    
    Route::get('/report', [StudentController::class, 'report'])
        ->name('student.report');
    
    Route::get('/payments', [StudentController::class, 'payments'])
        ->name('student.payments');

    // Fee Payment routes
    Route::post('/fee/pay', [\App\Http\Controllers\FeePaymentController::class, 'pay'])
        ->name('fee.pay');
    Route::get('/fee/esewa/check', [\App\Http\Controllers\FeePaymentController::class, 'check'])
        ->name('fee.esewa.check');
    Route::get('/payment/failed', function() {
        return view('payment.failure');
    })->name('payment.failed');
});


