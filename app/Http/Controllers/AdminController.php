<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subject;
use App\Models\StudentDetails;
use App\Models\SchoolClass;
use App\Models\Report;
use App\Models\FeeStructure;
use App\Models\FeePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalSubjects = Subject::count();
        
        // Get male and female student counts
        $maleStudents = User::where('role', 'student')
                           ->whereHas('studentDetails', function($query) {
                               $query->where('gender', 'male');
                           })
                           ->count();
        
        $femaleStudents = User::where('role', 'student')
                             ->whereHas('studentDetails', function($query) {
                                 $query->where('gender', 'female');
                             })
                             ->count();
        
        // Get monthly payment data for the current year
        $currentYear = now()->year;
        $monthlyPayments = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $monthlyTotal = \App\Models\FeePayment::whereYear('payment_date', $currentYear)
                                                 ->whereMonth('payment_date', $month)
                                                 ->sum('paid_amount');
            $monthlyPayments[] = (float) $monthlyTotal;
        }
        
        // Calculate today's attendance percentage
        $today = now()->toDateString();
        
        // Get total students who have attendance records for today
        $totalAttendanceToday = \App\Models\Attendance::whereDate('attendance_date', $today)->count();
        
        // Get students who are present today (status = 'present')
        $presentToday = \App\Models\Attendance::whereDate('attendance_date', $today)
                                            ->where('status', 'present')
                                            ->count();
        
        // Calculate attendance percentage
        $attendancePercentage = $totalAttendanceToday > 0 ? round(($presentToday / $totalAttendanceToday) * 100) : 0;

        // Calculate average grade percentage from all grades
        $grades = \App\Models\Grade::all();
        $averageGrade = 'N/A';
        
        if ($grades->count() > 0) {
            $totalPercentage = 0;
            foreach ($grades as $grade) {
                if ($grade->total_marks > 0) {
                    $percentage = ($grade->marks_obtained / $grade->total_marks) * 100;
                    $totalPercentage += $percentage;
                }
            }
            $averagePercentage = $totalPercentage / $grades->count();
            
            // Convert percentage to letter grade
            if ($averagePercentage >= 90) $averageGrade = 'A+';
            elseif ($averagePercentage >= 80) $averageGrade = 'A';
            elseif ($averagePercentage >= 70) $averageGrade = 'B+';
            elseif ($averagePercentage >= 60) $averageGrade = 'B';
            elseif ($averagePercentage >= 50) $averageGrade = 'C+';
            elseif ($averagePercentage >= 40) $averageGrade = 'C';
            elseif ($averagePercentage >= 30) $averageGrade = 'D';
            else $averageGrade = 'F';
        }

        return view('admin.dashboard', compact('totalStudents', 'totalSubjects', 'attendancePercentage', 'averageGrade', 'maleStudents', 'femaleStudents', 'monthlyPayments'));
    }
    
    public function allStudents(Request $request)
    {
        $query = User::where('role', 'student')->with(['studentDetails.class']);

        // Get unique academic years for dropdown
        $academicYears = SchoolClass::distinct()->pluck('academic_year')->sort()->values();

        // Search by student ID
        if ($request->filled('student_id')) {
            $query->whereHas('studentDetails', function($q) use ($request) {
                $q->where('student_id', 'like', '%' . $request->student_id . '%');
            });
        }

        // Filter by academic year
        if ($request->filled('academic_year')) {
            $query->whereHas('studentDetails.class', function($q) use ($request) {
                $q->where('academic_year', $request->academic_year);
            });
        }

        // Search by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Handle sorting
        if ($request->filled('sort') && $request->filled('direction')) {
            $sortColumn = $request->sort;
            $sortDirection = $request->direction;

            switch ($sortColumn) {
                case 'id':
                    $query->orderBy('id', $sortDirection);
                    break;
                case 'student_id':
                    $query->join('student_details', 'users.id', '=', 'student_details.user_id')
                          ->orderBy('student_details.student_id', $sortDirection)
                          ->select('users.*');
                    break;
                case 'first_name':
                    $query->orderBy('first_name', $sortDirection);
                    break;
                case 'email':
                    $query->orderBy('email', $sortDirection);
                    break;
                case 'contact_no':
                    $query->orderBy('contact_no', $sortDirection);
                    break;
                case 'class_name':
                    $query->join('student_details', 'users.id', '=', 'student_details.user_id')
                          ->join('school_classes', 'student_details.class_id', '=', 'school_classes.id')
                          ->orderBy('school_classes.class_name', $sortDirection)
                          ->select('users.*');
                    break;
                case 'academic_year':
                    $query->join('student_details', 'users.id', '=', 'student_details.user_id')
                          ->join('school_classes', 'student_details.class_id', '=', 'school_classes.id')
                          ->orderBy('school_classes.academic_year', $sortDirection)
                          ->select('users.*');
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $students = $query->paginate(10)->appends($request->query());

        return view('admin.students.list', compact('students', 'academicYears'));
    }
    
    public function studentDetails(Request $request, $id = null)
    {
        $student = null;
        
        if ($id) {
            $student = User::where('role', 'student')
                          ->with(['studentDetails.class'])
                          ->findOrFail($id);
        } elseif ($request->has('student_id')) {
            $student = User::where('role', 'student')
                          ->with(['studentDetails.class'])
                          ->whereHas('studentDetails', function($q) use ($request) {
                              $q->where('student_id', $request->student_id);
                          })
                          ->first();
            
            if (!$student) {
                return back()->withErrors(['student_id' => 'Student not found']);
            }
        }
        
        return view('admin.students.details', compact('student'));
    }
    
    public function admissionForm()
    {
        $classes = SchoolClass::all();
        return view('admin.students.admission', compact('classes'));
    }
    
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'contact_no' => 'required|string|max:20',
            'generated_password' => 'required|string|min:8',
            // Student details validation
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'address' => 'required|string',
            'class_id' => 'required|exists:school_classes,id',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'admission_date' => 'nullable|date',
        ]);
        
        // Use the generated password from the form
        $generatedPassword = $validated['generated_password'];
        
        // Create user first
        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'contact_no' => $validated['contact_no'],
            'password' => Hash::make($generatedPassword),
            'role' => 'student',
        ]);
        
        // Generate student ID
        $studentId = $this->generateStudentId();
        
        // Create student details
        StudentDetails::create([
            'user_id' => $user->id,
            'student_id' => $studentId,
            'gender' => $validated['gender'],
            'dob' => $validated['dob'],
            'address' => $validated['address'],
            'class_id' => $validated['class_id'],
            'parent_name' => $validated['parent_name'] ?? null,
            'parent_phone' => $validated['parent_phone'] ?? null,
            'admission_date' => $validated['admission_date'] ?? now()->toDateString(),
        ]);
        
        // Send email with login credentials
        try {
            $this->sendStudentCredentialsEmail($user, $studentId, $generatedPassword);
            $emailStatus = 'Email sent successfully';
        } catch (\Exception $e) {
            $emailStatus = 'Student created but email failed to send: ' . $e->getMessage();
        }
        
        flash()
            ->option('timeout', 5000)
            ->success('Student added successfully! ' . $emailStatus);
            
        return redirect()->route('admin.students.all');
    }
    
    /**
     * Send email with student login credentials
     */
    private function sendStudentCredentialsEmail($user, $studentId, $password)
    {
        $data = [
            'student_name' => $user->first_name . ' ' . $user->last_name,
            'email' => $user->email,
            'student_id' => $studentId,
            'password' => $password,
            'login_url' => route('student.login.form')
        ];
        
        Mail::send('emails.student-credentials', $data, function($message) use ($user) {
            $message->to($user->email, $user->first_name . ' ' . $user->last_name)
                    ->subject('Your Student Account Credentials - ' . config('app.name'));
        });
    }
    
    private function generateStudentId()
    {
        $year = date('Y');
        $lastStudent = StudentDetails::where('student_id', 'like', $year . '%')
                          ->orderBy('student_id', 'desc')
                          ->first();

        if ($lastStudent) {
            $lastNumber = intval(substr($lastStudent->student_id, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $year . $newNumber;
    }
    
    public function editStudent(User $student)
    {
        $student->load('studentDetails');
        $classes = SchoolClass::all();
        return view('admin.students.edit', compact('student', 'classes'));
    }
    
    public function updateStudent(Request $request, User $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $student->id,
            'contact_no' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            // Student details validation
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'address' => 'required|string',
            'class_id' => 'required|exists:school_classes,id',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'admission_date' => 'nullable|date',
        ]);
        
        // Update user
        $userData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'] ?? null,
            'contact_no' => $validated['contact_no'],
        ];
        
        if ($validated['password']) {
            $userData['password'] = Hash::make($validated['password']);
        }
        
        $student->update($userData);
        
        // Update student details
        $student->studentDetails()->updateOrCreate(
            ['user_id' => $student->id],
            [
                'gender' => $validated['gender'],
                'dob' => $validated['dob'],
                'address' => $validated['address'],
                'class_id' => $validated['class_id'],
                'parent_name' => $validated['parent_name'] ?? null,
                'parent_phone' => $validated['parent_phone'] ?? null,
                'admission_date' => $validated['admission_date'] ?? $student->studentDetails->admission_date ?? now()->toDateString(),
            ]
        );
        
        flash()
            ->option('timeout', 3000)
            ->success('Student updated successfully!');
            
        return redirect()->route('admin.students.all');
    }
    
    public function destroyStudent(User $student)
    {
        // Delete student details first (will cascade due to foreign key)
        $student->studentDetails()->delete();
        $student->delete();
        
        flash()
            ->option('timeout', 3000)
            ->success('Student deleted successfully!');
            
        return redirect()->route('admin.students.all');
    }

    // Report management methods
    public function reportsIndex()
    {
        return view('admin.reports.index');
    }

    public function viewReports()
    {
        // Get reports from database with student and class information
        $reports = Report::with(['student', 'schoolClass'])
                        ->orderBy('created_at', 'desc')
                        ->get();
        
        // Format reports for the view (to maintain compatibility with existing view)
        $allReports = [];
        foreach ($reports as $report) {
            $allReports[] = [
                'report_id' => $report->report_id,
                'report_title' => $report->report_title,
                'generated_date' => $report->created_at->format('F j, Y'),
                'student_id' => $report->student_id,
                'class_id' => $report->class_id,
                'student_name' => $report->student->first_name . ' ' . $report->student->last_name,
                'class_name' => $report->schoolClass->class_name
            ];
        }

        return view('admin.reports.view', compact('allReports'));
    }

    public function generateReport()
    {
        $classes = SchoolClass::all();
        
        return view('admin.reports.generate', compact('classes'));
    }

    public function processGenerateReport(Request $request)
    {
        $validated = $request->validate([
            'student' => 'required|exists:users,id',
            'class' => 'required|exists:school_classes,id'
        ]);

        // Get student and class information
        $student = User::with('studentDetails')->findOrFail($validated['student']);
        $class = SchoolClass::findOrFail($validated['class']);

        // Check if report already exists for this student and class
        $existingReport = Report::where('student_id', $student->id)
                               ->where('class_id', $class->id)
                               ->first();

        if ($existingReport) {
            // Update existing report
            $existingReport->update([
                'report_title' => $student->first_name . ' ' . $student->last_name . ' - ' . $class->class_name,
                'updated_at' => now()
            ]);
            $report = $existingReport;
        } else {
            // Create new report in database
            $report = Report::create([
                'student_id' => $student->id,
                'class_id' => $class->id,
                'report_title' => $student->first_name . ' ' . $student->last_name . ' - ' . $class->class_name
            ]);
        }

        flash()
            ->option('timeout', 5000)
            ->success('Report generated successfully for ' . $student->first_name . ' ' . $student->last_name . '!');
            
        return redirect()->route('admin.reports.view');
    }

    public function getClassData($classId)
    {
        try {
            // Get students for the selected class
            $students = User::where('role', 'student')
                           ->with('studentDetails')
                           ->whereHas('studentDetails', function($q) use ($classId) {
                               $q->where('class_id', $classId);
                           })
                           ->orderBy('first_name')
                           ->get();

            // Get subjects for the selected class through class_subjects table
            $subjects = Subject::whereHas('classSubjects', function($q) use ($classId) {
                               $q->where('class_id', $classId);
                           })
                           ->orderBy('name')
                           ->get();

            // Get grades for students in this class
            $grades = \App\Models\Grade::whereHas('student.studentDetails', function($q) use ($classId) {
                                          $q->where('class_id', $classId);
                                      })
                                      ->select('grade')
                                      ->distinct()
                                      ->orderByRaw("FIELD(grade, 'A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'F')")
                                      ->pluck('grade');

            // Get exams for the selected class
            $exams = \App\Models\Exam::with('subject')
                                   ->where('class_id', $classId)
                                   ->orderBy('name')
                                   ->get();

            return response()->json([
                'students' => $students,
                'subjects' => $subjects,
                'grades' => $grades,
                'exams' => $exams
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch class data'], 500);
        }
    }

    public function reportDetails($report_id)
    {
        // Get report from database
        $report = Report::with(['student.studentDetails.class', 'schoolClass'])
                       ->where('report_id', $report_id)
                       ->first();
        
        if (!$report) {
            return redirect()->route('admin.reports.view')->with('error', 'Report not found.');
        }
        
        $student = $report->student;
        $class = $report->schoolClass;
        
        if (!$student) {
            return redirect()->route('admin.reports.view')->with('error', 'Student data not found.');
        }
        
        // Get subjects for this class
        $subjects = collect();
        if ($class) {
            $subjects = Subject::whereHas('classSubjects', function($q) use ($class) {
                $q->where('class_id', $class->id);
            })->get();
        }
        
        // Get grades for this student
        $grades = \App\Models\Grade::where('student_id', $student->id)
                                  ->with(['subject', 'exam'])
                                  ->get();
        
        // Calculate attendance percentage
        $totalAttendanceDays = \App\Models\Attendance::where('student_id', $student->id)->count();
        $presentDays = \App\Models\Attendance::where('student_id', $student->id)
                                           ->where('status', 'present')
                                           ->count();
        
        $attendancePercentage = $totalAttendanceDays > 0 ? round(($presentDays / $totalAttendanceDays) * 100, 1) : 0;
        
        // Group grades by subject
        $subjectGrades = [];
        foreach ($grades as $grade) {
            $subjectName = $grade->subject->name ?? 'Unknown Subject';
            if (!isset($subjectGrades[$subjectName])) {
                $subjectGrades[$subjectName] = [];
            }
            $subjectGrades[$subjectName][] = $grade;
        }
        
        // Calculate average grade for each subject
        $subjectAverages = [];
        foreach ($subjectGrades as $subjectName => $gradeList) {
            $totalMarks = 0;
            $totalPossible = 0;
            foreach ($gradeList as $grade) {
                $totalMarks += $grade->marks_obtained;
                $totalPossible += $grade->total_marks;
            }
            $percentage = $totalPossible > 0 ? round(($totalMarks / $totalPossible) * 100, 1) : 0;
            $subjectAverages[$subjectName] = [
                'percentage' => $percentage,
                'grade' => $this->getLetterGrade($percentage)
            ];
        }
        
        $reportData = [
            'title' => $report->report_title,
            'generated_date' => $report->created_at->format('F j, Y'),
            'student' => $student,
            'class' => $class,
            'subjects' => $subjects,
            'grades' => $grades,
            'attendance_percentage' => $attendancePercentage,
            'subject_averages' => $subjectAverages,
            'report_index' => $report->report_id,
            'total_attendance_days' => $totalAttendanceDays,
            'present_days' => $presentDays
        ];
        
        return view('admin.reports.details', compact('reportData'));
    }
    
    private function getLetterGrade($percentage)
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 30) return 'D';
        return 'F';
    }

    public function deleteReport($report_id)
    {
        // Find the report in database
        $report = Report::where('report_id', $report_id)->first();
        
        if (!$report) {
            return response()->json(['error' => 'Report not found.'], 404);
        }
        
        // Get the report title for the flash message
        $reportTitle = $report->report_title;
        
        // Delete the report from database
        $report->delete();
        
        // Set flash message
        flash()
            ->option('timeout', 5000)
            ->success("Report '{$reportTitle}' has been deleted successfully!");
        
        // Return success response
        return response()->json(['success' => true]);
    }

    // Payment management methods
    public function paymentsAssign()
    {
        $students = StudentDetails::with(['user', 'class'])->get();
        $feeStructures = FeeStructure::with('schoolClass')->get();
        
        return view('admin.payments.assign', compact('students', 'feeStructures'));
    }

    public function paymentsList(Request $request)
    {
        $query = FeePayment::with(['student.user', 'student.class', 'feeStructure.schoolClass']);

        // Search by transaction code or student name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhereHas('student.user', function($userQuery) use ($search) {
                      $userQuery->where('first_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        // Sorting functionality
        $sortColumn = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Map sort columns to actual database columns
        $sortMapping = [
            'id' => 'id',
            'transaction_code' => 'transaction_code',
            'student_name' => 'student_name', // Will be handled with join
            'class_name' => 'class_name', // Will be handled with join
            'paid_amount' => 'paid_amount',
            'payment_status' => 'payment_status',
            'payment_date' => 'payment_date'
        ];

        if (array_key_exists($sortColumn, $sortMapping)) {
            if ($sortColumn === 'student_name') {
                // Join with users table for student name sorting
                $query->join('student_details', 'fee_payments.student_id', '=', 'student_details.id')
                      ->join('users', 'student_details.user_id', '=', 'users.id')
                      ->select('fee_payments.*')
                      ->orderBy('users.first_name', $sortDirection);
            } elseif ($sortColumn === 'class_name') {
                // Join with school_classes table for class name sorting
                $query->join('student_details', 'fee_payments.student_id', '=', 'student_details.id')
                      ->join('school_classes', 'student_details.class_id', '=', 'school_classes.id')
                      ->select('fee_payments.*')
                      ->orderBy('school_classes.class_name', $sortDirection);
            } else {
                $query->orderBy($sortMapping[$sortColumn], $sortDirection);
            }
        } else {
            // Default sorting
            $query->orderBy('created_at', 'desc');
        }

        $feePayments = $query->paginate(20)->appends($request->query());

        // Get classes for filter
        $classes = SchoolClass::orderBy('class_name')->get();

        // Calculate summary statistics
        $totalPayments = FeePayment::count();
        $totalAmount = FeePayment::sum('paid_amount');
        $todayPayments = FeePayment::whereDate('payment_date', today())->count();
        $todayAmount = FeePayment::whereDate('payment_date', today())->sum('paid_amount');

        return view('admin.payments.list', compact(
            'feePayments', 
            'classes', 
            'totalPayments', 
            'totalAmount', 
            'todayPayments', 
            'todayAmount'
        ));
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:student_details,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'paid_amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:255'
        ]);

        FeePayment::create($validated);

        flash()
            ->option('timeout', 5000)
            ->success('Payment recorded successfully!');

        return redirect()->route('admin.payments.list');
    }

    // Fee Structure CRUD methods
    public function feeStructureIndex(Request $request)
    {
        $query = FeeStructure::with('schoolClass');

        // Filter by academic year
        if ($request->filled('academic_year')) {
            $query->byAcademicYear($request->academic_year);
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->byClass($request->class_id);
        }

        // Sorting functionality
        $sortColumn = $request->get('sort', 'academic_year');
        $sortDirection = $request->get('direction', 'desc');

        // Map sort columns to actual database columns
        $sortMapping = [
            'id' => 'id',
            'class_name' => 'class_id', // Will be handled with join
            'academic_year' => 'academic_year',
            'amount' => 'amount',
            'created_at' => 'created_at'
        ];

        if (array_key_exists($sortColumn, $sortMapping)) {
            if ($sortColumn === 'class_name') {
                // Join with school_classes table for class name sorting
                $query->join('school_classes', 'fee_structures.class_id', '=', 'school_classes.id')
                      ->select('fee_structures.*')
                      ->orderBy('school_classes.class_name', $sortDirection);
            } else {
                $query->orderBy($sortMapping[$sortColumn], $sortDirection);
            }
        } else {
            // Default sorting
            $query->orderBy('academic_year', 'desc')->orderBy('class_id');
        }

        $feeStructures = $query->paginate(10)->appends($request->query());

        // Get unique academic years and classes for filters
        $academicYears = FeeStructure::distinct()->pluck('academic_year')->sort()->values();
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.fee-structure.index', compact('feeStructures', 'academicYears', 'classes'));
    }

    public function feeStructureCreate()
    {
        $classes = SchoolClass::orderBy('class_name')->get();
        return view('admin.fee-structure.create', compact('classes'));
    }

    public function feeStructureStore(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'academic_year' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        // Check if fee structure already exists for this class and academic year
        $existing = FeeStructure::where('class_id', $validated['class_id'])
                                ->where('academic_year', $validated['academic_year'])
                                ->first();

        if ($existing) {
            return back()->withErrors(['class_id' => 'Fee structure already exists for this class and academic year.'])
                        ->withInput();
        }

        FeeStructure::create($validated);

        flash()
            ->option('timeout', 5000)
            ->success('Fee structure created successfully!');

        return redirect()->route('admin.fee-structure.index');
    }

    public function feeStructureShow(FeeStructure $feeStructure)
    {
        $feeStructure->load('schoolClass');
        return view('admin.fee-structure.show', compact('feeStructure'));
    }

    public function feeStructureEdit(FeeStructure $feeStructure)
    {
        $classes = SchoolClass::orderBy('class_name')->get();
        return view('admin.fee-structure.edit', compact('feeStructure', 'classes'));
    }

    public function feeStructureUpdate(Request $request, FeeStructure $feeStructure)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'academic_year' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        // Check if fee structure already exists for this class and academic year (excluding current record)
        $existing = FeeStructure::where('class_id', $validated['class_id'])
                                ->where('academic_year', $validated['academic_year'])
                                ->where('id', '!=', $feeStructure->id)
                                ->first();

        if ($existing) {
            return back()->withErrors(['class_id' => 'Fee structure already exists for this class and academic year.'])
                        ->withInput();
        }

        $feeStructure->update($validated);

        flash()
            ->option('timeout', 5000)
            ->success('Fee structure updated successfully!');

        return redirect()->route('admin.fee-structure.index');
    }

    public function feeStructureDestroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();

        flash()
            ->option('timeout', 5000)
            ->success('Fee structure deleted successfully!');

        return redirect()->route('admin.fee-structure.index');
    }
}
