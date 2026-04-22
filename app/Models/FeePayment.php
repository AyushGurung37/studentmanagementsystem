<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FeePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'fee_structure_id',
        'paid_amount',
        'payment_date',
        'payment_method',
        'transaction_code'
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'payment_date' => 'date'
    ];

    /**
     * Boot the model and generate transaction code
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($feePayment) {
            if (empty($feePayment->transaction_code)) {
                $feePayment->transaction_code = $feePayment->generateTransactionCode();
            }
        });
    }

    /**
     * Generate unique transaction code
     */
    public function generateTransactionCode()
    {
        do {
            $code = 'TXN' . date('Ymd') . strtoupper(Str::random(6));
        } while (self::where('transaction_code', $code)->exists());

        return $code;
    }

    /**
     * Get the student details that owns the fee payment.
     */
    public function student()
    {
        return $this->belongsTo(StudentDetails::class, 'student_id');
    }

    /**
     * Get the fee structure that owns the fee payment.
     */
    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class, 'fee_structure_id');
    }

    /**
     * Get the user through student details
     */
    public function user()
    {
        return $this->hasOneThrough(User::class, StudentDetails::class, 'id', 'id', 'student_id', 'user_id');
    }

    /**
     * Scope for filtering by student
     */
    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope for filtering by fee structure
     */
    public function scopeByFeeStructure($query, $feeStructureId)
    {
        return $query->where('fee_structure_id', $feeStructureId);
    }

    /**
     * Scope for filtering by payment method
     */
    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Get payment status based on fee structure amount
     */
    public function getPaymentStatusAttribute()
    {
        if (!$this->feeStructure) {
            return 'Unknown';
        }

        $totalAmount = $this->feeStructure->amount;
        $paidAmount = $this->paid_amount;

        if ($paidAmount >= $totalAmount) {
            return 'Fully Paid';
        } elseif ($paidAmount > 0) {
            return 'Partially Paid';
        } else {
            return 'Unpaid';
        }
    }

    /**
     * Get remaining amount to be paid
     */
    public function getRemainingAmountAttribute()
    {
        if (!$this->feeStructure) {
            return 0;
        }

        return max(0, $this->feeStructure->amount - $this->paid_amount);
    }
}