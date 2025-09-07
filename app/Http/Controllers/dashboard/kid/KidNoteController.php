<?php

namespace App\Http\Controllers\dashboard\kid;

use App\Models\Note;
use App\Models\KidNote;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KidNoteController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'kid_id' => 'nullable|exists:kids,id',
        ]);

        $noteData = [
            'description' => $request->description,
            'kid_id' => $request->kid_id,
        ];

        if (Auth::guard('admin')->check()) {
            $noteData['admin_id'] = Auth::guard('admin')->user()->id;
        } elseif (Auth::guard('teacher')->check()) {
            $noteData['teacher_id'] = Auth::guard('teacher')->user()->id;
        } else {
            return redirect()->back()->withErrors('Unauthorized user');
        }

        KidNote::create($noteData);

        $notes = KidNote::where('kid_id', $request->kid_id)->latest()->get();

        $notesHtml = view('components.students.noteKid', compact('notes'))->render();
        return response()->json([
            'success' => true,
            'message' => 'Note saved successfully.',
            'notesHtml' => $notesHtml,
        ]);
    }

        // Controller Method
    public function filterNotes(Request $request)
    {
        $teacherId = $request->input('teacher_id');
        $kidId = $request->input('kid_id'); // Assuming kid_id is also being passed

        if ($teacherId) {
            $notes = KidNote::where('kid_id', $kidId)
                ->where('teacher_id', $teacherId)
                ->latest()
                ->get();
        } else {
            // If no teacher selected, return all notes for the kid
            $notes = KidNote::where('kid_id', $kidId)
                ->latest()
                ->get();
        }

        $notesHtml = view('components.students.noteKid', compact('notes'))->render();

        return response()->json([
            'success' => true,
            'notesHtml' => $notesHtml,
        ]);
}


}

