<?php

namespace App\Http\Controllers\Api\parentApp;

use App\Models\Kid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function getAttendance(Request $request)
    {
        $request->validate([
            'kid_id' => 'required|numeric',
            'date' => 'nullable',
        ]);
    
        $selectedMonth = $request->input('date');
        $kid = Kid::findOrFail($request->kid_id);
    
        $kidAttendances = collect();
    
        if ($kid->kidAttendances) {
            $month = $selectedMonth ? Carbon::parse($selectedMonth) : Carbon::now();
            $startOfMonth = $month->startOfMonth()->toDateString();
            $endOfMonth = $month->endOfMonth()->toDateString();
    
            $kidAttendances = $kid->kidAttendances()
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();
    
    
            $attendanceData = $kidAttendances->map(function ($attendance) {
                return [
                    'date' => Carbon::parse($attendance->date)->format('Y-m-d'),
                    'type' => $attendance->type
                ];
            });
    
            $typeCounts = $attendanceData->groupBy('type')->map->count();
    
            $percentages = [
                'Present' => $typeCounts->get('Present', 0),  
                'Absent' => $typeCounts->get('Absent', 0),    
                'Holiday' => $typeCounts->get('Holiday', 0), 
            ];
    
            $success = [
                'code' => 200,
                'status' => true,
                'data' => [
                    'attendance_data' => $attendanceData,
                    'percentages' => $percentages,
                ],
                'message' => 'success',
            ];
        } else {
            $success = [
                'code' => 200,
                'status' => true,
                'data' => [
                    'attendance_data' => [],
                    'percentages' => [
                        'Present' => 0,
                        'Absent' => 0,
                        'Holiday' => 0,
                    ],
                ],
                'message' => 'success',
            ];
        }
    
        return response()->json($success, 200);
    }
    
}
