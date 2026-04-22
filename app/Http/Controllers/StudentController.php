<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Report;
use Carbon\Carbon;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user();
        
        // Calculate attendance rate
        $totalAttendance = Attendance::where('student_id', $student->id)->count();
        $presentAttendance = Attendance::where('student_id', $student->id)
            ->where('status', 'present')
            ->count();
        
        $attendanceRate = $totalAttendance > 0 ? round(($presentAttendance / $totalAttendance) * 100, 1) : 0;
        
        // Get enrolled subjects count (if student has class assigned)
        $enrolledSubjects = 0;
        if ($student->studentDetails && $student->studentDetails->class_id) {
            $enrolledSubjects = \App\Models\ClassSubject::where('class_id', $student->studentDetails->class_id)->count();
        }
        
        // Calculate average grade using actual grades assigned by admin
        $averageGrade = 'N/A';
        $grades = \App\Models\Grade::where('student_id', $student->id)->get();
        if ($grades->count() > 0) {
            // Get all letter grades assigned by admin
            $letterGrades = $grades->pluck('grade')->filter()->toArray();
            
            if (!empty($letterGrades)) {
                // Convert letter grades to numeric values for averaging
                $gradePoints = [];
                foreach ($letterGrades as $grade) {
                    $gradePoints[] = $this->convertGradeToPoints($grade);
                }
                
                // Calculate average grade points
                $averagePoints = array_sum($gradePoints) / count($gradePoints);
                
                // Convert back to letter grade
                $averageGrade = $this->convertPointsToGrade($averagePoints);
            }
        }
        
        // Get monthly attendance data for the current year
        $currentYear = now()->year;
        $monthlyAttendance = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $totalMonthlyAttendance = Attendance::where('student_id', $student->id)
                ->whereYear('attendance_date', $currentYear)
                ->whereMonth('attendance_date', $month)
                ->count();
            
            $presentMonthlyAttendance = Attendance::where('student_id', $student->id)
                ->whereYear('attendance_date', $currentYear)
                ->whereMonth('attendance_date', $month)
                ->where('status', 'present')
                ->count();
            
            $monthlyRate = $totalMonthlyAttendance > 0 ? round(($presentMonthlyAttendance / $totalMonthlyAttendance) * 100, 1) : 0;
            $monthlyAttendance[] = $monthlyRate;
        }
        
        // Get grades data for bar chart
        $gradesData = [];
        if ($student->studentDetails && $student->studentDetails->class_id) {
            // Get grades for this student
            $grades = \App\Models\Grade::where('student_id', $student->id)
                ->with(['subject'])
                ->get();
            
            // Group grades by subject and calculate average percentage
            $subjectGrades = [];
            foreach ($grades as $grade) {
                $subjectName = $grade->subject->name ?? 'Unknown Subject';
                if (!isset($subjectGrades[$subjectName])) {
                    $subjectGrades[$subjectName] = [
                        'total_marks' => 0,
                        'total_possible' => 0,
                        'count' => 0
                    ];
                }
                $subjectGrades[$subjectName]['total_marks'] += $grade->marks_obtained;
                $subjectGrades[$subjectName]['total_possible'] += $grade->total_marks;
                $subjectGrades[$subjectName]['count']++;
            }
            
            // Calculate percentages for each subject
            foreach ($subjectGrades as $subjectName => $data) {
                if ($data['total_possible'] > 0) {
                    $percentage = round(($data['total_marks'] / $data['total_possible']) * 100, 1);
                    $gradesData[] = [
                        'subject' => $subjectName,
                        'percentage' => $percentage
                    ];
                }
            }
            
            // Sort by percentage descending
            usort($gradesData, function($a, $b) {
                return $b['percentage'] <=> $a['percentage'];
            });
        }
        
        // Get messages for the student's class
        $messages = [];
        if ($student->studentDetails && $student->studentDetails->class_id) {
            $messages = \App\Models\Message::where('class_id', $student->studentDetails->class_id)
                ->latest()
                ->limit(5) // Show only the latest 5 messages
                ->get();
        }
        
        return view('student.dashboard', compact('attendanceRate', 'enrolledSubjects', 'averageGrade', 'messages', 'monthlyAttendance', 'gradesData'));
    }

    public function attendance()
    {
        return view('student.attendance');
    }

    public function getAttendanceData()
    {
        $student = Auth::user();
        
        // Get attendance data for the last 12 months
        $attendanceData = [];
        $months = [];
        $totalPresent = 0;
        $totalAbsent = 0;
        $totalDays = 0;
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->format('M Y');
            $months[] = $monthName;
            
            // Get total days in the month where attendance was marked
            $monthTotalDays = Attendance::where('student_id', $student->id)
                ->whereYear('attendance_date', $date->year)
                ->whereMonth('attendance_date', $date->month)
                ->count();
            
            // Get present days
            $monthPresentDays = Attendance::where('student_id', $student->id)
                ->whereYear('attendance_date', $date->year)
                ->whereMonth('attendance_date', $date->month)
                ->where('status', 'present')
                ->count();
            
            // Get absent days
            $monthAbsentDays = $monthTotalDays - $monthPresentDays;
            
            // Calculate attendance percentage
            $attendancePercentage = $monthTotalDays > 0 ? round(($monthPresentDays / $monthTotalDays) * 100, 1) : 0;
            
            $attendanceData[] = $attendancePercentage;
            
            // Add to totals
            $totalPresent += $monthPresentDays;
            $totalAbsent += $monthAbsentDays;
            $totalDays += $monthTotalDays;
        }
        
        // Calculate overall attendance percentage
        $overallAttendance = $totalDays > 0 ? round(($totalPresent / $totalDays) * 100, 1) : 0;
        
        return response()->json([
            'months' => $months,
            'attendance' => $attendanceData,
            'stats' => [
                'overall_attendance' => $overallAttendance,
                'total_present' => $totalPresent,
                'total_absent' => $totalAbsent,
                'total_days' => $totalDays
            ]
        ]);
    }
    public function getDailyAttendanceData()
    {
        $student = Auth::user();

        // Get current month's attendance data
        $currentMonth = Carbon::now();
        $startOfMonth = $currentMonth->copy()->startOfMonth();
        $endOfMonth = $currentMonth->copy()->endOfMonth();

        // Get all attendance records for the current month for this student
        $attendanceRecords = Attendance::where('student_id', $student->id)
            ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
            ->orderBy('attendance_date')
            ->get();

        // Group by date and calculate daily stats
        $dailyStats = [];
        $totalPresent = 0;
        $totalAbsent = 0;
        $totalDays = 0;

        foreach ($attendanceRecords as $record) {
            $date = $record->attendance_date->format('M j');
            $isPresent = $record->status === 'present';

            $dailyStats[] = [
                'date' => $date,
                'present' => $isPresent ? 1 : 0,
                'absent' => $isPresent ? 0 : 1,
                'percentage' => $isPresent ? 100 : 0
            ];

            if ($isPresent) {
                $totalPresent++;
            } else {
                $totalAbsent++;
            }
            $totalDays++;
        }

        // Calculate overall attendance percentage
        $overallAttendance = $totalDays > 0 ? round(($totalPresent / $totalDays) * 100, 1) : 0;

        return response()->json([
            'dailyStats' => $dailyStats,
            'stats' => [
                'overall_attendance' => $overallAttendance,
                'total_present' => $totalPresent,
                'total_absent' => $totalAbsent,
                'total_days' => $totalDays
            ]
        ]);
    }
    public function getMonthlyAttendanceData(Request $request)
    {
        $student = Auth::user();
        $monthYear = $request->get('month', now()->format('Y-m'));

        try {
            $selectedDate = \Carbon\Carbon::createFromFormat('Y-m', $monthYear);

            $attendanceRecords = Attendance::where('student_id', $student->id)
                ->whereRaw("DATE_FORMAT(attendance_date, '%Y-%m') = ?", [$monthYear])
                ->orderBy('attendance_date')
                ->get();

                \Log::info([
                    'requested_month' => $monthYear,
                    'records' => $attendanceRecords->pluck('attendance_date'),
                ]);

            if ($attendanceRecords->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data available',
                    'dailyStats' => [],
                    'stats' => [
                        'overall_attendance' => 0,
                        'total_present' => 0,
                        'total_absent' => 0,
                        'total_days' => 0
                    ]
                ]);
            }

            $dailyStats = [];
            $totalPresent = 0;
            $totalAbsent = 0;
            $totalDays = 0;

            foreach ($attendanceRecords as $record) {
                $attendanceDate = \Carbon\Carbon::parse($record->attendance_date);
                $isPresent = $record->status === 'present';

                $dailyStats[] = [
                    'date' => $attendanceDate->format('M j'),
                    'present' => $isPresent ? 1 : 0,
                    'absent' => $isPresent ? 0 : 1,
                    'percentage' => $isPresent ? 100 : 0,
                ];

                if ($isPresent) {
                    $totalPresent++;
                } else {
                    $totalAbsent++;
                }

                $totalDays++;
            }

            $overallAttendance = $totalDays > 0
                ? round(($totalPresent / $totalDays) * 100, 1)
                : 0;

            return response()->json([
                'success' => true,
                'message' => 'Data loaded successfully',
                'dailyStats' => $dailyStats,
                'stats' => [
                    'overall_attendance' => $overallAttendance,
                    'total_present' => $totalPresent,
                    'total_absent' => $totalAbsent,
                    'total_days' => $totalDays
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid month format',
                'dailyStats' => [],
                'stats' => [
                    'overall_attendance' => 0,
                    'total_present' => 0,
                    'total_absent' => 0,
                    'total_days' => 0
                ]
            ]);
        }
    }

    public function profile()
    {
        $student = Auth::user();
        return view('student.profile', compact('student'));
    }

    public function routine()
    {
        $student = Auth::user();
        $routines = [];
        $className = null;

        // Check if student has class assigned
        if ($student->studentDetails && $student->studentDetails->class_id) {
            $classId = $student->studentDetails->class_id;

            // Get class information
            $class = \App\Models\SchoolClass::find($classId);
            $className = $class ? $class->class_name . ' - ' . $class->academic_year : null;

            // Get weekly schedule for the student's class
            $routines = \App\Models\Routine::getWeeklyScheduleForClass($classId);
        }

        return view('student.routine', compact('routines', 'className'));
    }
    public function subjects()
    {
        $student = Auth::user();
        $subjects = [];
        $className = null;

        // Check if student has class assigned
        if ($student->studentDetails && $student->studentDetails->class_id) {
            $classId = $student->studentDetails->class_id;

            // Get class information
            $class = \App\Models\SchoolClass::find($classId);
            $className = $class ? $class->class_name . ' - ' . $class->academic_year : null;

            // Get subjects assigned to the student's class
            $subjects = \App\Models\ClassSubject::where('class_id', $classId)
                ->with('subject')
                ->get()
                ->map(function ($classSubject) {
                    return [
                        'id' => $classSubject->subject->id,
                        'name' => $classSubject->subject->name,
                        'subject_code' => $classSubject->subject->subject_code,
                        'description' => $classSubject->subject->description
                    ];
                });
        }

        return view('student.subjects', compact('subjects', 'className'));
    }

    public function grades()
    {
        $student = Auth::user();
        $grades = [];
        $className = null;

        // Check if student has class assigned
        if ($student->studentDetails && $student->studentDetails->class_id) {
            $classId = $student->studentDetails->class_id;

            // Get class information
            $class = \App\Models\SchoolClass::find($classId);
            $className = $class ? $class->class_name . ' - ' . $class->academic_year : null;

            // Get grades for the student
            $grades = \App\Models\Grade::where('student_id', $student->id)
                ->with(['subject', 'exam', 'schoolClass'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('student.grades', compact('grades', 'className'));
    }

    public function updateProfile(Request $request)
    {
        $student = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_no' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        // Update basic info
        $student->first_name = $request->first_name;
        $student->last_name = $request->last_name;
        
        if ($request->filled('contact_no')) {
            $student->contact_no = $request->contact_no;
        } else {
            // Clear contact_no if empty
            $student->contact_no = null;
        }

        // Update password if provided
        if ($request->filled('password')) {
            $student->password = Hash::make($request->password);
        }

        $student->save();

        return redirect()->route('student.profile')
            ->with('success', 'Profile updated successfully!');
    }

    public function report()
    {
        $student = Auth::user();
        $className = null;
        $reportData = null;

        // Check if student has class assigned
        if ($student->studentDetails && $student->studentDetails->class_id) {
            $classId = $student->studentDetails->class_id;

            // Get class information
            $class = \App\Models\SchoolClass::find($classId);
            $className = $class ? $class->class_name . ' - ' . $class->academic_year : null;

            // Look for a report generated for this student in database
            $report = Report::where('student_id', $student->id)
                           ->with(['student', 'schoolClass'])
                           ->first();
            
            if ($report) {
                // Found a report for this student, prepare the data in the same format as admin
                $reportData = $this->prepareStudentReportData($student, $class, $report);
            }
        }

        return view('student.report', compact('className', 'reportData'));
    }

    public function payments()
    {
        $student = Auth::user();
        $studentDetails = $student->studentDetails;
        
        if (!$studentDetails) {
            return view('student.payments')->with('error', 'Student details not found');
        }

        // Get fee structures for student's class
        $feeStructures = \App\Models\FeeStructure::where('class_id', $studentDetails->class_id)
                                                ->with('schoolClass')
                                                ->get();

        // Get payment history for this student
        $paymentHistory = \App\Models\FeePayment::where('student_id', $studentDetails->id)
                                               ->with('feeStructure.schoolClass')
                                               ->orderBy('payment_date', 'desc')
                                               ->get();

        // Calculate totals
        $totalFees = $feeStructures->sum('amount');
        $totalPaid = $paymentHistory->sum('paid_amount');
        $pendingAmount = $totalFees - $totalPaid;
        $paymentPercentage = $totalFees > 0 ? round(($totalPaid / $totalFees) * 100, 1) : 0;

        // Get fee breakdown with payment status
        $feeBreakdown = [];
        foreach ($feeStructures as $feeStructure) {
            $paidForThisFee = \App\Models\FeePayment::where('student_id', $studentDetails->id)
                                                   ->where('fee_structure_id', $feeStructure->id)
                                                   ->sum('paid_amount');
            
            $feeBreakdown[] = [
                'id' => $feeStructure->id,
                'name' => $feeStructure->schoolClass->class_name . ' Fee',
                'description' => 'Academic Year ' . $feeStructure->academic_year,
                'amount' => $feeStructure->amount,
                'paid' => $paidForThisFee,
                'pending' => max(0, $feeStructure->amount - $paidForThisFee),
                'status' => $paidForThisFee >= $feeStructure->amount ? 'paid' : 'pending'
            ];
        }

        return view('student.payments', compact(
            'totalFees', 
            'totalPaid', 
            'pendingAmount', 
            'paymentPercentage', 
            'feeBreakdown', 
            'paymentHistory',
            'studentDetails'
        ));
    }

    private function prepareStudentReportData($student, $class, $report)
    {
        // Get subjects for this class
        $subjects = \App\Models\Subject::whereHas('classSubjects', function($q) use ($class) {
            $q->where('class_id', $class->id);
        })->get();
        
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
        
        return [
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

    private function convertGradeToPoints($grade)
    {
        $gradePoints = [
            'A+' => 4.0,
            'A'  => 3.7,
            'B+' => 3.3,
            'B'  => 3.0,
            'C+' => 2.7,
            'C'  => 2.0,
            'D'  => 1.0,
            'F'  => 0.0
        ];
        
        return $gradePoints[$grade] ?? 0.0;
    }

    private function convertPointsToGrade($points)
    {
        if ($points >= 3.85) return 'A+';
        if ($points >= 3.5) return 'A';
        if ($points >= 3.15) return 'B+';
        if ($points >= 2.85) return 'B';
        if ($points >= 2.35) return 'C+';
        if ($points >= 1.5) return 'C';
        if ($points >= 0.5) return 'D';
        return 'F';
    }
}
