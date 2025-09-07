<?php

namespace App\Http\Controllers\dashboard\teacher;

use App\Models\TeacherNote;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TeacherNoteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $noteData = [
            'description' => $request->description,
            'teacher_id' => $request->teacher_id,
            'admin_id' => Auth::guard('admin')->user()->id,
        ];

        TeacherNote::create($noteData);

        $notes = TeacherNote::where('teacher_id', $request->teacher_id)->latest()->get();
        $notesHtml = view('components.teachers.noteTeacher', compact('notes'))->render();

        return response()->json([
            'success' => true,
            'message' => 'Note saved successfully.',
            'notesHtml' => $notesHtml,
        ]);
    }

}
