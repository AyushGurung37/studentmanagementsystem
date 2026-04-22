<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'subject_code',
        'name',
        'credit_hours',
    ];

    protected $casts = [
        'credit_hours' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Subject belongs to many classes through class_subjects pivot table
    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subjects', 'subject_id', 'class_id');
    }

    // Subject has many class_subjects
    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class, 'subject_id');
    }
}
