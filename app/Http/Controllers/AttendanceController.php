<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClass = null;
        $students = collect();
        $attendanceData = [];
        $currentMonth = $request->get('month', now()->format('Y-m'));
        
        // Generate months for dropdown (current year only)
        $months = [];
        $currentYear = now()->year;
        $currentMonthNum = now()->month;
        
        for ($month = 1; $month <= 12; $month++) {
            $monthValue = sprintf('%d-%02d', $currentYear, $month);
            $monthLabel = Carbon::create($currentYear, $month, 1)->format('F');
            $months[] = [
                'value' => $monthValue,
                'label' => $monthLabel,
                'current' => ($month == $currentMonthNum)
            ];
        }

        if ($request->filled('class_id')) {
            $selectedClass = SchoolClass::findOrFail($request->class_id);
            
            // Get students in the selected class
            $students = User::where('role', 'student')
                ->whereHas('studentDetails', function($q) use ($request) {
                    $q->where('class_id', $request->class_id);
                })
                ->with('studentDetails')
                ->orderBy('first_name')
                ->get();

            // Get attendance data for the month
            $startDate = Carbon::parse($currentMonth . '-01');
            $endDate = $startDate->copy()->endOfMonth();
            
            // Prepare attendance data array
            foreach ($students as $student) {
                $attendanceData[$student->id] = [];
                for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
                    $dateStr = $date->format('Y-m-d');
                    
                    // Get attendance for this specific student and date
                    $attendance = Attendance::where('student_id', $student->id)
                        ->where('class_id', $request->class_id)
                        ->where('attendance_date', $dateStr)
                        ->first();
                    
                    $attendanceData[$student->id][$dateStr] = $attendance ? $attendance->status : null;
                }
            }
        }

        return view('admin.attendance.index', compact(
            'classes', 
            'selectedClass', 
            'students', 
            'attendanceData', 
            'currentMonth',
            'months'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'attendance_date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent'
        ]);

        foreach ($request->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'class_id' => $request->class_id,
                    'attendance_date' => $request->attendance_date,
                ],
                [
                    'status' => $status,
                    'marked_by' => auth()->id(),
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully!');
    }

    public function analytics(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClass = null;
        $analyticsData = [];
        $currentMonth = $request->get('month', now()->format('Y-m'));
        $currentYear = $request->get('year', now()->format('Y'));

        if ($request->filled('class_id') && $request->filled('month')) {
            $selectedClass = SchoolClass::findOrFail($request->class_id);
            
            // Get students in the selected class
            $students = User::where('role', 'student')
                ->whereHas('studentDetails', function($q) use ($request) {
                    $q->where('class_id', $request->class_id);
                })
                ->with('studentDetails')
                ->get();

            $totalStudents = $students->count();

            if ($totalStudents > 0) {
                // Monthly analytics
                $startDate = Carbon::parse($currentMonth . '-01');
                $endDate = $startDate->copy()->endOfMonth();
                $totalDays = $startDate->diffInDays($endDate) + 1;

                $monthlyAttendance = Attendance::where('class_id', $request->class_id)
                    ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->get();

                $presentCount = $monthlyAttendance->where('status', 'present')->count();
                $absentCount = $monthlyAttendance->where('status', 'absent')->count();
                $totalMarked = $presentCount + $absentCount;

                // Daily attendance for the month - only include days with attendance records
                $dailyStats = [];
                $datesWithAttendance = $monthlyAttendance->pluck('attendance_date')->unique()->sort();
                
                foreach ($datesWithAttendance as $dateStr) {
                    $date = Carbon::parse($dateStr);
                    $dayAttendance = $monthlyAttendance->where('attendance_date', $dateStr);
                    $dayPresent = $dayAttendance->where('status', 'present')->count();
                    $dayAbsent = $dayAttendance->where('status', 'absent')->count();
                    $dayTotal = $dayPresent + $dayAbsent;
                    
                    $dailyStats[] = [
                        'date' => $date->format('M j'),
                        'present' => $dayPresent,
                        'absent' => $dayAbsent,
                        'total' => $dayTotal,
                        'percentage' => $dayTotal > 0 ? round(($dayPresent / $dayTotal) * 100, 1) : 0
                    ];
                }

                // Student-wise analytics
                $studentStats = [];
                foreach ($students as $student) {
                    $studentAttendance = $monthlyAttendance->where('student_id', $student->id);
                    $studentPresent = $studentAttendance->where('status', 'present')->count();
                    $studentAbsent = $studentAttendance->where('status', 'absent')->count();
                    $studentTotal = $studentPresent + $studentAbsent;
                    
                    $studentStats[] = [
                        'name' => $student->first_name . ' ' . $student->last_name,
                        'present' => $studentPresent,
                        'absent' => $studentAbsent,
                        'total' => $studentTotal,
                        'percentage' => $studentTotal > 0 ? round(($studentPresent / $studentTotal) * 100, 1) : 0
                    ];
                }

                // Sort students by attendance percentage
                usort($studentStats, function($a, $b) {
                    return $b['percentage'] <=> $a['percentage'];
                });

                $analyticsData = [
                    'totalStudents' => $totalStudents,
                    'totalDays' => $totalDays,
                    'presentCount' => $presentCount,
                    'absentCount' => $absentCount,
                    'totalMarked' => $totalMarked,
                    'overallPercentage' => $totalMarked > 0 ? round(($presentCount / $totalMarked) * 100, 1) : 0,
                    'dailyStats' => $dailyStats,
                    'studentStats' => $studentStats,
                    'averageDaily' => $totalDays > 0 ? round($totalMarked / $totalDays / $totalStudents * 100, 1) : 0
                ];
            }
        }

        return view('admin.attendance.analytics', compact(
            'classes', 
            'selectedClass', 
            'analyticsData', 
            'currentMonth',
            'currentYear'
        ));
    }

    public function markDaily(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClass = null;
        $students = collect();
        $attendanceDate = $request->get('date', now()->format('Y-m-d'));

        if ($request->filled('class_id')) {
            $selectedClass = SchoolClass::findOrFail($request->class_id);
            
            $students = User::where('role', 'student')
                ->whereHas('studentDetails', function($q) use ($request) {
                    $q->where('class_id', $request->class_id);
                })
                ->with(['studentDetails', 'attendances' => function($q) use ($attendanceDate) {
                    $q->where('attendance_date', $attendanceDate);
                }])
                ->orderBy('first_name')
                ->get();
        }

        return view('admin.attendance.daily', compact(
            'classes', 
            'selectedClass', 
            'students', 
            'attendanceDate'
        ));
    }
}