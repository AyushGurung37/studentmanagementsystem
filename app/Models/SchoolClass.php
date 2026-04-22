<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = [
        'class_name',
        'academic_year'
    ];

    // Class has many students
    public function students()
    {
        return $this->hasMany(StudentDetails::class, 'class_id');
    }

    // Class has many attendances
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'class_id');
    }

    // Class has many subjects through class_subjects pivot table
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subjects', 'class_id', 'subject_id');
    }

    // Class has many class_subjects
    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class, 'class_id');
    }
}
