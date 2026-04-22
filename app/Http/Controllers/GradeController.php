<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Exam;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with(['student.studentDetails', 'schoolClass', 'subject', 'exam']);

        // Filter by student name if provided
        if ($request->filled('student_name')) {
            $query->whereHas('student', function($q) use ($request) {
                $searchTerm = $request->student_name;
                $q->where(function($subQuery) use ($searchTerm) {
                    // Search in individual fields
                    $subQuery->where('first_name', 'like', '%' . $searchTerm . '%')
                             ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                             // Search in concatenated full name
                             ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $searchTerm . '%']);
                });
            });
        }

        // Apply filters
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        // Handle related table sorting with joins
        if ($sortBy === 'student_name') {
            $query->join('users', 'grades.student_id', '=', 'users.id')
                  ->orderBy('users.first_name', $sortDirection)
                  ->select('grades.*');
        } else if ($sortBy === 'class_name') {
            $query->join('school_classes', 'grades.class_id', '=', 'school_classes.id')
                  ->orderBy('school_classes.class_name', $sortDirection)
                  ->select('grades.*');
        } else if ($sortBy === 'subject_name') {
            $query->join('subjects', 'grades.subject_id', '=', 'subjects.id')
                  ->orderBy('subjects.name', $sortDirection)
                  ->select('grades.*');
        } else if ($sortBy === 'exam_name') {
            $query->join('exams', 'grades.exam_id', '=', 'exams.id')
                  ->orderBy('exams.name', $sortDirection)
                  ->select('grades.*');
        } else if (in_array($sortBy, ['id', 'marks_obtained', 'grade', 'created_at'])) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $grades = $query->paginate(10);

        // Get filter options
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('name')->get();
        $exams = Exam::with('schoolClass')->orderBy('name')->get();

        return view('admin.grades.index', compact('grades', 'classes', 'subjects', 'exams'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.grades.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_id' => 'required|string',
            'marks_obtained' => 'required|numeric|min:0',
            'total_marks' => 'required|numeric|min:1',
            'remarks' => 'nullable|string|max:500'
        ]);

        // Find the actual exam ID based on exam name, class, and subject
        $exam = Exam::where('name', $request->exam_id)
                   ->where('class_id', $request->class_id)
                   ->where('subject_id', $request->subject_id)
                   ->first();

        if (!$exam) {
            return back()->withErrors(['exam_id' => 'Selected exam not found for this class and subject combination.'])->withInput();
        }

        // Check for duplicate entry
        $existingGrade = Grade::where([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'exam_id' => $exam->id
        ])->first();

        if ($existingGrade) {
            return back()->withErrors(['error' => 'Grade already exists for this student, subject, and exam combination.'])->withInput();
        }

        // Validate marks
        if ($request->marks_obtained > $request->total_marks) {
            return back()->withErrors(['marks_obtained' => 'Marks obtained cannot be greater than total marks.'])->withInput();
        }

        $grade = new Grade([
            'student_id' => $request->student_id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'exam_id' => $exam->id,
            'marks_obtained' => $request->marks_obtained,
            'total_marks' => $request->total_marks,
            'remarks' => $request->remarks
        ]);
        $grade->grade = $grade->calculateGrade();
        $grade->save();

        return redirect()->route('admin.grades.index')->with('success', 'Grade added successfully.');
    }


    public function edit(Grade $grade)
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.grades.edit', compact('grade', 'classes'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_id' => 'required|string',
            'marks_obtained' => 'required|numeric|min:0',
            'total_marks' => 'required|numeric|min:1',
            'remarks' => 'nullable|string|max:500'
        ]);

        // Find the actual exam ID based on exam name, class, and subject
        $exam = Exam::where('name', $request->exam_id)
                   ->where('class_id', $request->class_id)
                   ->where('subject_id', $request->subject_id)
                   ->first();

        if (!$exam) {
            return back()->withErrors(['exam_id' => 'Selected exam not found for this class and subject combination.'])->withInput();
        }

        // Check for duplicate entry (excluding current grade)
        $existingGrade = Grade::where([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'exam_id' => $exam->id
        ])->where('id', '!=', $grade->id)->first();

        if ($existingGrade) {
            return back()->withErrors(['error' => 'Grade already exists for this student, subject, and exam combination.'])->withInput();
        }

        // Validate marks
        if ($request->marks_obtained > $request->total_marks) {
            return back()->withErrors(['marks_obtained' => 'Marks obtained cannot be greater than total marks.'])->withInput();
        }

        $grade->fill([
            'student_id' => $request->student_id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'exam_id' => $exam->id,
            'marks_obtained' => $request->marks_obtained,
            'total_marks' => $request->total_marks,
            'remarks' => $request->remarks
        ]);
        $grade->grade = $grade->calculateGrade();
        $grade->save();

        return redirect()->route('admin.grades.index')->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('admin.grades.index')->with('success', 'Grade deleted successfully.');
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
    /**
     * Get students for a specific class
     */
    public function getStudentsByClass($classId)
    {
        $students = User::where('role', 'student')
            ->whereHas('studentDetails', function($query) use ($classId) {
                $query->where('class_id', $classId);
            })
            ->with('studentDetails')
            ->orderBy('first_name')
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->first_name . ' ' . $student->last_name,
                    'student_id' => $student->studentDetails->student_id ?? null
                ];
            });

        return response()->json(['students' => $students]);
    }

    /**
     * Get exams for a specific class (grouped by exam type)
     */
    public function getExamsByClass($classId)
    {
        // Get unique exam types for the class
        $exams = Exam::where('class_id', $classId)
            ->select('name', 'class_id')
            ->distinct()
            ->with('schoolClass')
            ->orderBy('name')
            ->get()
            ->map(function ($exam) {
                return [
                    'name' => $exam->name,
                    'class_name' => $exam->schoolClass->class_name,
                    'display_name' => $exam->name . ' - ' . $exam->schoolClass->class_name
                ];
            });

        return response()->json(['exams' => $exams]);
    }

}