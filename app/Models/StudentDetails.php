<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDetails extends Model
{
    protected $fillable = [
        'student_id',
        'gender',
        'dob',
        'address',
        'user_id',
        'class_id',
        'parent_name',
        'parent_phone',
        'admission_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Student belongs to Class
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the fee payments for this student.
     */
    public function feePayments()
    {
        return $this->hasMany(FeePayment::class, 'student_id');
    }

    /**
     * Get total paid amount by this student
     */
    public function getTotalPaidAmountAttribute()
    {
        return $this->feePayments()->sum('paid_amount');
    }


}
