<?php

namespace App\Http\Controllers;

use App\Models\Routine;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoutineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Routine::with(['schoolClass', 'subject']);
        
        // Filter by class if provided
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        
        $routines = $query->orderBy('day_of_week')
                         ->orderBy('start_time')
                         ->get();
        
        $classes = SchoolClass::all();
        
        // Group routines by day and class for better display
        $groupedRoutines = $routines->groupBy(['class_id', 'day_of_week']);
        
        return view('admin.routine.index', compact('routines', 'classes', 'groupedRoutines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        
        return view('admin.routine.create', compact('classes', 'subjects', 'days'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'day_of_week' => 'required|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'end_time.after' => 'End time must be after start time.',
        ]);

        // Check for time conflicts
        $conflict = Routine::where('class_id', $request->class_id)
            ->where('day_of_week', $request->day_of_week)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['time_conflict' => 'Time slot conflicts with existing routine.'])->withInput();
        }

        Routine::create($request->all());

        return redirect()->route('admin.routine.index')->with('success', 'Routine created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Routine $routine)
    {
        $routine->load(['schoolClass', 'subject']);
        return view('admin.routine.show', compact('routine'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Routine $routine)
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        
        return view('admin.routine.edit', compact('routine', 'classes', 'subjects', 'days'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Routine $routine)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'day_of_week' => 'required|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'end_time.after' => 'End time must be after start time.',
        ]);

        // Check for time conflicts (excluding current routine)
        $conflict = Routine::where('class_id', $request->class_id)
            ->where('day_of_week', $request->day_of_week)
            ->where('id', '!=', $routine->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['time_conflict' => 'Time slot conflicts with existing routine.'])->withInput();
        }

        $routine->update($request->all());

        return redirect()->route('admin.routine.index')->with('success', 'Routine updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Routine $routine)
    {
        $routine->delete();
        return redirect()->route('admin.routine.index')->with('success', 'Routine deleted successfully.');
    }
    /**
     * Get subjects for a specific class
     */
    public function getSubjectsByClass($classId)
    {
        $class = SchoolClass::with('subjects')->find($classId);

        if (!$class) {
            return response()->json(['subjects' => []]);
        }

        $subjects = $class->subjects->map(function ($subject) {
            return [
                'id' => $subject->id,
                'name' => $subject->name
            ];
        });

        return response()->json(['subjects' => $subjects]);
    }
}
