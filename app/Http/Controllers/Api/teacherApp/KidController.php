<?php

namespace App\Http\Controllers\Api\teacherApp;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\Chat;
use App\Models\Classroom;
use App\Models\TrParentChat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KidController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id =  $teacher->nursery_id;
        $classrooms = $teacher->classrooms()->get()->makeHidden('pivot')->where('status', 'active');
        $classroomData = [];

        foreach ($classrooms as $classroom) {
            $kidCount = $classroom->kids->where('status', 'active')->count();
            $classroomData[] = [
                'name' => $classroom->name,
                'id' => $classroom->id,
                'image' => asset('storage/'.$classroom->image),
                'kidCount' => $kidCount
            ];
        }

        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] =  $classroomData;
        $success['message'] = 'success';

        return response()->json($success, 200);
    }

    public function classroomKid(Request $request)
    {
        $teacher = auth()->user();
        $classroom_id = $request->input('classroom_id');
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
        ]);
        $classroom = Classroom::findOrFail($classroom_id);
        $kids = $classroom->kids->where('status', 'active');
        $kidData = [];
        foreach ($kids as $kid) {
            $kidData[] = [
                'name' => $kid->name,
                'id' => $kid->id,
               'image' => url($kid->image),
                'classroom' => $kid->classroom ? $kid->classroom->name : null,
            ];
        }
        $success = [
            'code' => 200,
            'status' => true,
            'data' =>  $kidData,
            'message' => 'Success',
        ];

        return response()->json($success, 200);
    }
   public function kidProfile(Request $request)
    {
        $teacher = auth()->user();
        $kid_id = $request->input('kid_id');

        $request->validate([
            'kid_id' => 'required|exists:kids,id',
        ]);

        $kid = Kid::with('classroom', 'parent')->findOrFail($kid_id);

        $birthDate = Carbon::parse($kid->birth_date);
        $now = Carbon::now();

        $ageInMonths = $birthDate->diffInMonths($now);
        $ageInYears = $birthDate->diffInYears($now);

        if ($ageInYears > 0) {
            $remainingMonths = $ageInMonths % 12; 
            $age = "{$ageInYears} year" . ($ageInYears > 1 ? 's' : '') . ($remainingMonths > 0 ? " and {$remainingMonths} month" . ($remainingMonths > 1 ? 's' : '') : '');
        } else {
            $age = "{$ageInMonths} month" . ($ageInMonths > 1 ? 's' : '');
        } 

        $chatId = null;
        if ($kid->parent) {
            $TrParentChat = TrParentChat::where('teacher_id', $teacher->id)
                ->where('parent_id', $kid->parent->id)
                ->where('nursery_id', $teacher->nursery_id)
                ->first();

            if ($TrParentChat) {
                $chat = Chat::where('tr_parent_chat_id', $TrParentChat->id)
                    ->where('nursery_id', $teacher->nursery_id)
                    ->first();

                if ($chat) {
                    $chatId = $chat->id;
                }
            }
        }

        $kidData = [
            'info' => [
                'name' => $kid->name,
                'image' => url($kid->image),
                'gender' => $kid->gender,
                'religion' => $kid->religion,
                'address' => $kid->address,
                'birth_date' => $kid->birth_date,
                'age' => $age, 
                'status' => $kid->status,
                'blood_type' => $kid->blood_type,
                'allergies' => $kid->allergies,
                'medication' => $kid->medication,
                'name_of_emergency' => $kid->name_of_emergency,
                'number_of_emergency' => $kid->number_of_emergency,
                'classroom' => $kid->classroom ? $kid->classroom->name : null,
            ],
            'parent' => $kid->parent ? [
                'id' => $kid->parent->id,
                'father_name' => $kid->parent->father_name,
                'mother_name' => $kid->parent->mother_name,
                'father_phone_number' => $kid->parent->father_phone_number,
                'mother_phone_number' => $kid->parent->mother_phone_number,
                'address' => $kid->parent->address,
            ] : null,
            'chat_id' => $chatId, // Return chat ID if it exists
        ];

        $success = [
            'code' => 200,
            'status' => true,
            'data' => $kidData,
            'message' => 'Success',
        ];

        return response()->json($success, 200);
    }


    

    
}
