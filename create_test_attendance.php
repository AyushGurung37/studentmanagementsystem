<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Get first student and admin
    $student = DB::table('users')->where('role', 'student')->first();
    $admin = DB::table('users')->where('role', 'admin')->first();
    
    if (!$student || !$admin) {
        echo "No student or admin found in database.\n";
        exit;
    }
    
    // Get student's class
    $studentDetails = DB::table('student_details')->where('user_id', $student->id)->first();
    
    if (!$studentDetails) {
        echo "No student details found.\n";
        exit;
    }
    
    echo "Creating attendance records for student: {$student->first_name} {$student->last_name}\n";
    
    // Create attendance records for March 2026
    $attendanceDates = [
        ['date' => '2026-03-20', 'status' => 'present'],
        ['date' => '2026-03-22', 'status' => 'absent'],
        ['date' => '2026-03-23', 'status' => 'present'],
        ['date' => '2026-03-24', 'status' => 'present'],
        ['date' => '2026-03-26', 'status' => 'present']
    ];
    
    foreach ($attendanceDates as $attendance) {
        // Check if record already exists
        $existing = DB::table('attendances')
            ->where('student_id', $student->id)
            ->where('attendance_date', $attendance['date'])
            ->first();
            
        if (!$existing) {
            DB::table('attendances')->insert([
                'student_id' => $student->id,
                'class_id' => $studentDetails->class_id,
                'attendance_date' => $attendance['date'],
                'status' => $attendance['status'],
                'marked_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "Created attendance record for {$attendance['date']} - {$attendance['status']}\n";
        } else {
            echo "Attendance record already exists for {$attendance['date']}\n";
        }
    }
    
    echo "Attendance records created successfully!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}