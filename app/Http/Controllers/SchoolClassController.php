<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SchoolClass::query();

        // Get unique academic years for dropdown
        $academicYears = SchoolClass::distinct()->pluck('academic_year')->sort()->values();

        // Search functionality
        if ($request->filled('class_name')) {
            $query->where('class_name', 'like', '%' . $request->class_name . '%');
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Sorting functionality
        $sortColumn = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        // Validate sort column to prevent SQL injection
        $allowedColumns = ['id', 'class_name', 'academic_year', 'created_at'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'created_at';
        }
        
        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $classes = $query->orderBy($sortColumn, $sortDirection)->paginate(10);

        return view('admin.classes.list', compact('classes', 'academicYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.classes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:255',
            'academic_year' => 'required|string|max:255',
        ]);

        SchoolClass::create([
            'class_name' => $request->class_name,
            'academic_year' => $request->academic_year,
        ]);

        return redirect()->route('admin.classes')->with('success', 'Class created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $class = SchoolClass::with(['students.user', 'subjects'])->findOrFail($id);
        return view('admin.classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $class = SchoolClass::findOrFail($id);
        return view('admin.classes.edit', compact('class'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'class_name' => 'required|string|max:255',
            'academic_year_id' => 'required|string|max:255',
        ]);

        $class = SchoolClass::findOrFail($id);
        $class->update([
            'class_name' => $request->class_name,
            'academic_year_id' => $request->academic_year_id,
        ]);

        return redirect()->route('admin.classes')->with('success', 'Class updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->delete();

        return redirect()->route('admin.classes')->with('success', 'Class deleted successfully!');
    }
}
