<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentDetails;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // First, create a school class if it doesn't exist
        $class = SchoolClass::firstOrCreate([
            'class_name' => 'Grade 10',
            'academic_year' => '2024-2025'
        ]);

        // Create the user
        $user = User::create([
            'first_name' => 'Ayush',
            'last_name' => 'Gurung',
            'email' => 'ayush@sms.com',
            'contact_no' => '+1234567891',
            'password' => Hash::make('student123'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        // Create student details
        StudentDetails::create([
            'user_id' => $user->id,
            'student_id' => '20240001',
            'gender' => 'male',
            'dob' => '2005-05-15',
            'address' => '456 Student Avenue, City, Country',
            'class_id' => $class->id,
            'parent_name' => 'Mr. Gurung',
            'parent_phone' => '+1234567892',
            'admission_date' => '2024-01-15',
        ]);

        // Create another student
        $user2 = User::create([
            'first_name' => 'Maria',
            'last_name' => 'Johnson',
            'email' => 'maria@sms.com',
            'contact_no' => '+1234567893',
            'password' => Hash::make('student123'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        StudentDetails::create([
            'user_id' => $user2->id,
            'student_id' => '20240002',
            'gender' => 'female',
            'dob' => '2005-08-22',
            'address' => '789 Student Boulevard, City, Country',
            'class_id' => $class->id,
            'parent_name' => 'Mrs. Johnson',
            'parent_phone' => '+1234567894',
            'admission_date' => '2024-01-15',
        ]);
    }
}
