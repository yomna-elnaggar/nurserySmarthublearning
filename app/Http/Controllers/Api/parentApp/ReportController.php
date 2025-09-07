<?php

namespace App\Http\Controllers\Api\parentApp;

use App\Models\Report;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
            'date' => 'required|date'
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
        $date = $request->date;
    
        $report = Report::where('kid_id', $kid_id)
            ->whereDate('created_at', $date)
            ->first();
    
        if ($report) {
            $kid = $report->kid;

            // Decode the JSON field 'food_management' into an array
            $foodManagement = json_decode($report->food_management, true);

            $reportData = [
                'report_id' => $report->id,
                'kid_id' => $report->kid_id,
                'kid_name' => $kid->name,
                'kid_image' => url($kid->image),
                'activity' => $report->activity,
                'food_management' => $foodManagement,
                'nap_from' => $report->nap_from,
                'nap_to' => $report->nap_to,
                'toilet_type' => $report->toilet_type,
                'toilet_from' => $report->toilet_from,
                'toilet_to' => $report->toilet_to,
                'toilet_tool' => $report->toilet_tool,
                'comments' => $report->Comments,
            ];
    
            return response()->json([
                'code' => 200,
                'status' => true,
                'data' => $reportData,
                'message' => 'Report retrieved successfully'
            ], 200);
        } else {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Report not found'
            ], 404);
        }
    }
}
