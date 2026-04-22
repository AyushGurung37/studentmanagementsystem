<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Subject::query();

        // Filter by academic year
        if ($request->filled('academic_year')) {
            $classIds = \App\Models\SchoolClass::where('academic_year', $request->academic_year)->pluck('id');
            $subjectIds = \App\Models\ClassSubject::whereIn('class_id', $classIds)->pluck('subject_id')->unique();
            
            if ($subjectIds->isNotEmpty()) {
                $query->whereIn('id', $subjectIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Load the classes relationship
        $query->with(['classes']);

        // Search by subject code
        if ($request->filled('subject_code')) {
            $query->where('subject_code', 'like', '%' . $request->subject_code . '%');
        }

        // Search by subject name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Search by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Handle sorting
        if ($request->filled('sort') && $request->filled('direction')) {
            $sortColumn = $request->sort;
            $sortDirection = $request->direction;

            switch ($sortColumn) {
                case 'id':
                    $query->orderBy('id', $sortDirection);
                    break;
                case 'subject_code':
                    $query->orderBy('subject_code', $sortDirection);
                    break;
                case 'name':
                    $query->orderBy('name', $sortDirection);
                    break;
                case 'credit_hours':
                    $query->orderBy('credit_hours', $sortDirection);
                    break;
                case 'created_at':
                    $query->orderBy('created_at', $sortDirection);
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $subjects = $query->paginate(10)->appends($request->query());

        // Get all unique academic years for the filter dropdown
        $academicYears = \App\Models\SchoolClass::distinct()
            ->pluck('academic_year')
            ->sort()
            ->values();

        return view('admin.subject.list', compact('subjects', 'academicYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subject.admission');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:255|unique:subjects,subject_code',
            'name' => 'required|string|max:255',
            'credit_hours' => 'required|integer|min:1|max:10',
        ]);

        Subject::create($validated);

        return redirect()->route('admin.subjects')->with('success', 'Subject added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        return view('admin.subject.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:255|unique:subjects,subject_code,' . $subject->id,
            'name' => 'required|string|max:255',
            'credit_hours' => 'required|integer|min:1|max:10',
        ]);

        $subject->update($validated);

        return redirect()->route('admin.subjects')->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects')->with('success', 'Subject deleted successfully!');
    }
}
