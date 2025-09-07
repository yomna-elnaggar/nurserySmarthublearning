<?php

namespace App\Http\Controllers\Api\teacherApp;

use Carbon\Carbon;
use App\Models\Report;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $classrooms = $teacher->classrooms()->get();
        $classroomData = [];

        foreach ($classrooms as $classroom) {
            $kidCount = $classroom->kids->count();
            $classroomData[] = [
                'name' => $classroom->name,
                'id' => $classroom->id,
                'image' => url('storage/'. $classroom->image),
                'kidCount' => $kidCount
            ];
        }

        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] = $classroomData;
        $success['message'] = 'success';

        return response()->json($success, 200);
    }

    public function store(Request $request)
    {
      //dd($request->all());
        $validator = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
            'activity' => 'nullable|in:Extremely Active,Lightly Active,Moderately Active',
            'food_management' => 'nullable',
            'nap_from' => 'nullable',
            'nap_to' => 'nullable',
            'toilet_type' => 'nullable|in:Stool,Urine',
            'toilet_from' => 'nullable',
            'toilet_to' => 'nullable',
            'toilet_tool' => 'nullable|in:Toilet,Booty,Diaper',
            'comments' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation error'
            ], 422);
        }

        $kid_id = $request->kid_id;
        $now = Carbon::now();

        $report = Report::where('kid_id', $kid_id)
            ->whereDate('created_at', $now->format('Y-m-d'))
            ->first();
      
 		 $food_management = $request->has('food_management') && is_array($request->food_management)
        ? json_encode($request->food_management)
        : $request->food_management;
      
        if ($report) {
            $report->update([
                'activity' => $request->activity,
                'food_management' => $food_management,
                'nap_from' => $request->nap_from,
                'nap_to' => $request->nap_to,
                'toilet_type' => $request->toilet_type,
                'toilet_from' => $request->toilet_from,
                'toilet_to' => $request->toilet_to,
                'toilet_tool' => $request->toilet_tool,
                'Comments' => $request->comments,
            ]);
            $statusCode = 200;
            $message = 'Report updated successfully';
        } else {
            $report = Report::create([
                'kid_id' => $kid_id,
                'activity' => $request->activity,
                'food_management' => $food_management,
                'nap_from' => $request->nap_from,
                'nap_to' => $request->nap_to,
                'toilet_type' => $request->toilet_type,
                'toilet_from' => $request->toilet_from,
                'toilet_to' => $request->toilet_to,
                'toilet_tool' => $request->toilet_tool,
                'Comments' => $request->comments,
                'created_at' => $now,
                'updated_at' => $now
            ]);
            $statusCode = 201;
            $message = 'Report created successfully';
        }
		$report->food_management = json_decode($report->food_management);
        return response()->json([
            'code' => $statusCode,
            'status' => true,
            'data' => $report,
            'message' => $message
        ], $statusCode);
    }

    public function show(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id'
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation error'
            ], 422);
        }
    
        $kid_id = $request->kid_id;
        $now = Carbon::now();
    
        $report = Report::where('kid_id', $kid_id)
            ->whereDate('created_at', $now->format('Y-m-d'))
            ->first();
    
        if ($report) {
            $kid = $report->kid;
            $kidAttendance = $kid->kidAttendances->where('date', $now->format('Y-m-d'))->first();
            
            $reportData = [
                'report_id' => $report->id,
                'kid_id' => $report->kid_id,
                'kid_name' => $kid->name,
                'kid_image' => url($kid->image),
                'kid_attendance' => $kidAttendance->type??'Absent',
                'activity' => $report->activity,
                'food_management' => json_decode($report->food_management),
                'nap_from' => $report->nap_from,
                'nap_to' => $report->nap_to,
                'toilet_type' => $report->toilet_type,
                'toilet_from' => $report->toilet_from,
                'toilet_to' => $report->toilet_to,
                'toilet_tool' => $report->toilet_tool,
                'comments' => $report->Comments,
            ];
    
            $success = [
                'code' => 200,
                'status' => true,
                'data' => $reportData,
                'message' => 'Report retrieved successfully'
            ];
            return response()->json($success, 200);
        } else {
            return response()->json([
                'code' => 200,
                'status' => false,
                'message' => 'Report not found'
            ], 200);
        }
    }
    
}
