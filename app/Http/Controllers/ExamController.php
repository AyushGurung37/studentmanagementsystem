<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $query = Exam::with(['schoolClass', 'subject']);
        
        // Filter by exam name if provided
        if ($request->filled('exam_name')) {
            $query->where('name', 'like', '%' . $request->exam_name . '%');
        }
        
        // Filter by class if provided
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        
        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        // Handle class name and academic year sorting with join
        if ($sortBy === 'class_name') {
            $query->join('school_classes', 'exams.class_id', '=', 'school_classes.id')
                  ->orderBy('school_classes.class_name', $sortDirection)
                  ->select('exams.*');
        } else if ($sortBy === 'academic_year') {
            $query->join('school_classes', 'exams.class_id', '=', 'school_classes.id')
                  ->orderBy('school_classes.academic_year', $sortDirection)
                  ->select('exams.*');
        } else if (in_array($sortBy, ['id', 'name', 'exam_date', 'total_marks', 'created_at'])) {
            $query->orderBy($sortBy, $sortDirection);
        }
        
        $exams = $query->paginate(10);
        $classes = SchoolClass::all();
        
        return view('admin.exams.index', compact('exams', 'classes'));
    }
    
    public function create()
    {
        $classes = SchoolClass::all();
        return view('admin.exams.create', compact('classes'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'nullable|date',
            'total_marks' => 'required|integer|min:1|max:100'
        ]);
        
        Exam::create($request->all());
        
        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam created successfully!');
    }
    
    public function show(Exam $exam)
    {
        $exam->load('schoolClass');
        return view('admin.exams.show', compact('exam'));
    }
    
    public function edit(Exam $exam)
    {
        $classes = SchoolClass::all();
        return view('admin.exams.edit', compact('exam', 'classes'));
    }
    
    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'nullable|date',
            'total_marks' => 'required|integer|min:1|max:100'
        ]);
        
        $exam->update($request->all());
        
        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam updated successfully!');
    }
    
    public function destroy(Exam $exam)
    {
        $exam->delete();
        
        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam deleted successfully!');
    }
}