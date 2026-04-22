<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'academic_year',
        'amount'
    ];

    protected $casts = [
        'amount' => 'decimal:2'
    ];

    /**
     * Get the class that owns the fee structure.
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the fee payments for this fee structure.
     */
    public function feePayments()
    {
        return $this->hasMany(FeePayment::class);
    }

    /**
     * Get total paid amount for this fee structure
     */
    public function getTotalPaidAttribute()
    {
        return $this->feePayments()->sum('paid_amount');
    }

    /**
     * Get remaining amount for this fee structure
     */
    public function getRemainingAmountAttribute()
    {
        return max(0, $this->amount - $this->total_paid);
    }

    /**
     * Scope for filtering by academic year
     */
    public function scopeByAcademicYear($query, $year)
    {
        return $query->where('academic_year', $year);
    }

    /**
     * Scope for filtering by class
     */
    public function scopeByClass($query, $classId)
    {
        return $query->where('class_id', $classId);
    }
}