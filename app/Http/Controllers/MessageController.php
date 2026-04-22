<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('schoolClass')->latest()->paginate(10);
        $classes = \App\Models\SchoolClass::orderBy('class_name')->get();
        return view('admin.messages.index', compact('messages', 'classes'));
    }

    public function show(Message $message)
    {
        $message->load('schoolClass');
        return view('admin.messages.show', compact('message'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'class_id' => 'required|exists:school_classes,id'
        ]);

        Message::create([
            'title' => $request->title,
            'message' => $request->message,
            'class_id' => $request->class_id
        ]);

        return redirect()->route('admin.messages.index')
            ->with('success', 'Message sent successfully!');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        
        return redirect()->route('admin.messages.index')
            ->with('success', 'Message deleted successfully!');
    }
}