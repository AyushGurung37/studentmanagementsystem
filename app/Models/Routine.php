<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Routine extends Model
{
    protected $fillable = [
        'class_id',
        'subject_id',
        'day_of_week',
        'start_time',
        'end_time'
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    // Days of the week in order
    public const DAYS_OF_WEEK = [
        'Sunday',
        'Monday', 
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday'
    ];

    /**
     * Get the class that owns the routine
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the subject that owns the routine
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Scope to filter by class
     */
    public function scopeForClass(Builder $query, $classId): Builder
    {
        return $query->where('class_id', $classId);
    }

    /**
     * Scope to filter by day of week
     */
    public function scopeForDay(Builder $query, $day): Builder
    {
        return $query->where('day_of_week', $day);
    }

    /**
     * Scope to filter by time range
     */
    public function scopeInTimeRange(Builder $query, $startTime, $endTime): Builder
    {
        return $query->where(function ($q) use ($startTime, $endTime) {
            $q->whereBetween('start_time', [$startTime, $endTime])
              ->orWhereBetween('end_time', [$startTime, $endTime])
              ->orWhere(function ($subQ) use ($startTime, $endTime) {
                  $subQ->where('start_time', '<=', $startTime)
                       ->where('end_time', '>=', $endTime);
              });
        });
    }

    /**
     * Scope to order by day and time
     */
    public function scopeOrderBySchedule(Builder $query): Builder
    {
        return $query->orderByRaw("FIELD(day_of_week, 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday')")
                     ->orderBy('start_time');
    }

    /**
     * Check if this routine conflicts with another time slot
     */
    public function hasConflictWith($classId, $dayOfWeek, $startTime, $endTime, $excludeId = null): bool
    {
        $query = static::where('class_id', $classId)
            ->where('day_of_week', $dayOfWeek)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($subQ) use ($startTime, $endTime) {
                      $subQ->where('start_time', '<=', $startTime)
                           ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Get formatted time range
     */
    public function getTimeRangeAttribute(): string
    {
        return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
    }

    /**
     * Get duration in minutes
     */
    public function getDurationAttribute(): int
    {
        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);
        return $end->diffInMinutes($start);
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute(): string
    {
        $minutes = $this->duration;
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0) {
            return $hours . 'h ' . ($remainingMinutes > 0 ? $remainingMinutes . 'm' : '');
        }
        
        return $remainingMinutes . 'm';
    }

    /**
     * Check if routine is currently active (happening now)
     */
    public function isCurrentlyActive(): bool
    {
        $now = Carbon::now();
        $currentDay = $now->format('l'); // Full day name
        $currentTime = $now->format('H:i');

        return $this->day_of_week === $currentDay &&
               $currentTime >= $this->start_time->format('H:i') &&
               $currentTime <= $this->end_time->format('H:i');
    }

    /**
     * Get next occurrence of this routine
     */
    public function getNextOccurrence(): Carbon
    {
        $now = Carbon::now();
        $dayIndex = array_search($this->day_of_week, self::DAYS_OF_WEEK);
        $currentDayIndex = $now->dayOfWeek;
        
        // Calculate days until next occurrence
        $daysUntil = ($dayIndex - $currentDayIndex + 7) % 7;
        
        // If it's today but the time has passed, schedule for next week
        if ($daysUntil === 0 && $now->format('H:i') > $this->start_time->format('H:i')) {
            $daysUntil = 7;
        }
        
        return $now->addDays($daysUntil)->setTimeFromTimeString($this->start_time->format('H:i:s'));
    }

    /**
     * Get day index for sorting
     */
    public function getDayIndexAttribute(): int
    {
        return array_search($this->day_of_week, self::DAYS_OF_WEEK);
    }

    /**
     * Static method to get routines for a specific class and day
     */
    public static function getClassScheduleForDay($classId, $day)
    {
        return static::with('subject')
            ->forClass($classId)
            ->forDay($day)
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Static method to get full week schedule for a class
     */
    public static function getWeeklyScheduleForClass($classId)
    {
        return static::with(['subject', 'schoolClass'])
            ->forClass($classId)
            ->orderBySchedule()
            ->get()
            ->groupBy('day_of_week');
    }

    /**
     * Static method to check for conflicts before creating/updating
     */
    public static function checkForConflicts($classId, $dayOfWeek, $startTime, $endTime, $excludeId = null): bool
    {
        $query = static::where('class_id', $classId)
            ->where('day_of_week', $dayOfWeek)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($subQ) use ($startTime, $endTime) {
                      $subQ->where('start_time', '<=', $startTime)
                           ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Get all routines happening today
     */
    public static function getTodaysRoutines()
    {
        $today = Carbon::now()->format('l');
        
        return static::with(['schoolClass', 'subject'])
            ->forDay($today)
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get current active routines
     */
    public static function getCurrentlyActiveRoutines()
    {
        $now = Carbon::now();
        $currentDay = $now->format('l');
        $currentTime = $now->format('H:i');

        return static::with(['schoolClass', 'subject'])
            ->forDay($currentDay)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime)
            ->get();
    }
}