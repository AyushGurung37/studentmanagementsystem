<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Exam;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "Checking database data:\n\n";
    
    $students = User::where('role', 'student')->count();
    echo "Students: {$students}\n";
    
    $classes = SchoolClass::count();
    echo "Classes: {$classes}\n";
    
    $subjects = Subject::count();
    echo "Subjects: {$subjects}\n";
    
    $exams = Exam::count();
    echo "Exams: {$exams}\n";
    
    if ($students > 0 && $classes > 0 && $subjects > 0 && $exams > 0) {
        echo "\nAll required data exists. You can now add grades.\n";
    } else {
        echo "\nMissing data. Please add:\n";
        if ($students == 0) echo "- Students\n";
        if ($classes == 0) echo "- Classes\n";
        if ($subjects == 0) echo "- Subjects\n";
        if ($exams == 0) echo "- Exams\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}