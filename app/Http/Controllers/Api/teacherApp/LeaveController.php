<?php
namespace App\Http\Controllers\Api\teacherApp;

use App\Models\Leave;
use App\Models\TeacherLeave;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LeaveController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_id' => 'required|exists:leaves,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
        ]);

        $teacher = auth()->user();
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $teacherLeave = TeacherLeave::create([
            'teacher_id' => $teacher->id,
            'leave_id' => $request->leave_id,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ]);
        $success['code'] = 201;
        $success['status'] = true;
        $success['message'] = 'Leave created successfully';

        return response()->json($success, 201);
    }

    public function index(Request $request)
    {
        $teacher = auth()->user();
        $nurseryId = $teacher->nursery_id;
    
        $leaveTypes = Leave::where('nursery_id', $nurseryId)->get();
        
        $teacherLeaves = TeacherLeave::where('teacher_id', $teacher->id)
            ->get()
            ->map(function ($teacherLeave) {
                return [
                    'id' => $teacherLeave->id,
                    'teacher_id' => $teacherLeave->teacher_id,
                    'leave_id' => $teacherLeave->leave_id,
                    'leave_name' => $teacherLeave->leave->name,  
                    'date_from' => $teacherLeave->date_from,
                    'date_to' => $teacherLeave->date_to,
                    'action' => $teacherLeave->action ?? 'Pending',
                    'created_at' => $teacherLeave->created_at,
                ];
            });

        $success = [
            'code' => 200,
            'status' => true,
            'message' => 'Leave data retrieved successfully',
            'data' => [
                'leave_types' => $leaveTypes,
                'teacher_leaves' => $teacherLeaves,
            ]
        ];

        return response()->json($success, 200);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_id' => 'required|exists:leaves,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $teacherLeave = TeacherLeave::find($request->id);

        if (!$teacherLeave) {
            return response()->json([
                'status' => false,
                'message' => 'Leave record not found',
            ], 404);
        }

        $teacherLeave->update([
            'leave_id' => $request->leave_id,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ]);

        return response()->json([
            'status' => true,
            'data' => $teacherLeave,
            'message' => 'Leave updated successfully',
        ], 200);
    }

    public function cancel(Request $request)
    {
        $teacherLeave = TeacherLeave::find($request->id);

        if (!$teacherLeave) {
            return response()->json([
                'status' => false,
                'message' => 'Leave record not found',
            ], 404);
        }

        $teacherLeave->delete();

        return response()->json([
            'code'=> 200,
            'status' => true,
            'message' => 'Leave deleted successfully',
        ], 200);
    }
}
