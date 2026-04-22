<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class ClassSubjectController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with(['subjects'])->get();
        $subjects = Subject::all();
        
        return view('admin.class-subjects.index', compact('classes', 'subjects'));
    }

    public function assign(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id'
        ]);

        $class = SchoolClass::findOrFail($request->class_id);
        
        // Sync subjects with the class (this will remove old assignments and add new ones)
        $class->subjects()->sync($request->subject_ids);

        return redirect()->back()->with('success', 'Subjects assigned to class successfully!');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id'
        ]);

        ClassSubject::where('class_id', $request->class_id)
                   ->where('subject_id', $request->subject_id)
                   ->delete();

        return redirect()->back()->with('success', 'Subject removed from class successfully!');
    }

    public function getClassSubjects($classId)
    {
        $class = SchoolClass::with('subjects')->findOrFail($classId);
        return response()->json($class->subjects);
    }
}