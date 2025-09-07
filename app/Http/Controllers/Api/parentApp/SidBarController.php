<?php

namespace App\Http\Controllers\Api\parentApp;

use App\Models\Kid;
use App\Models\Chat;
use App\Models\TrParentChat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SidBarController extends Controller
{
    public function switch(Request $request)
    {
        $parent = auth()->user();
        $nursery_id = $parent->nursery_id;

        $request->validate([
            'kid_id' => 'required|numeric',
        ]);

        $kids = Kid::where('parent_id', $parent->id)
            ->select('id', 'name', 'image', 'classroom_id')
            ->with('classroom:id,name')->where('status', 'active') 
            ->get();

        $kids = $kids->map(function ($kid) use ($request) {
            return [
                'id' => $kid->id,
                'name' => $kid->name,
                'classroom' => $kid->classroom?->name ?? 'not exist',
                'image' => url($kid->image),
                'ActiveNow' => $kid->id == $request->kid_id ? 1 : 0,
            ];
        });

        $success = [
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => $kids,
        ];

        return response()->json($success, 200);
    }

    public function Subjects(Request $request)
    {
        $parent = auth()->user();
        $nursery_id = $parent->nursery_id;

        $request->validate([
            'kid_id' => 'required|numeric',
        ]);

        $kid = Kid::findOrFail($request->kid_id);
        $classroom = $kid->classroom;
      
      	if (!$classroom) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'This kid is not assigned to any classroom.',
            ], 404);
        }

        $subjects = $classroom->subjects()->with('teachers')->where('status', 'active')->get();
        $colors = ['#00B4D31A', '#F8DD88', '#5E5E9D', '#FB644D'];
        $subjectsData = $subjects->map(function ($subject, $index) use ($kid, $parent, $nursery_id,$colors) {
            $colorIndex = $index % count($colors); 
            return [
                'subject_name' => $subject->name,
                'color' => $colors[$colorIndex], 
                'teachers' => $subject->teachers->map(function ($teacher) use ($parent, $nursery_id) {
                    // Check if chat exists between parent and teacher
                    $TrParentChat = TrParentChat::where('teacher_id', $teacher->id)
                        ->where('parent_id', $parent->id)
                        ->where('nursery_id', $nursery_id)
                        ->first();

                    $chatId = null;
                    if ($TrParentChat) {
                        $chat = Chat::where('tr_parent_chat_id', $TrParentChat->id)
                            ->where('nursery_id', $nursery_id)
                            ->first();
                        if ($chat) {
                            $chatId = $chat->id;
                        }
                    }

                    return [
                        'id' => $teacher->id,
                        'name' => $teacher->name,
                        'phone_number' => $teacher->phone_number,
                      	'gender' => $teacher->gender ?? '-',
                        'chat_id' => $chatId, 
                    ];
                }),
            ];
        });

        $success = [
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => $subjectsData,
        ];

        return response()->json($success, 200);
    }


}
