<?php

namespace App\Http\Controllers\Api\teacherApp;

use App\Models\TeacherAttendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class AttendancesController extends Controller
{
    public function checkIn(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date_format:Y-m-d H:i:s',
            'date' => 'required|date_format:Y-m-d',
        ]);

        $teacher = auth()->user();

        $attendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('date', $request->date)
            ->first();


        if ($attendance) {

            $attendance->update([
                'check_in' => $request->check_in,
                'date' => $request->date,
                'type' => 'Present',
            ]);
        }else {
            $attendance = TeacherAttendance::create([
                'teacher_id' => $teacher->id,
                'check_in' => $request->check_in,
                'date' => $request->date,
                'type' => 'Present',
            ]);
        }

        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'Check-in successful',
        ], 200);
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'check_out' => 'required|date_format:Y-m-d H:i:s',
            'date' => 'required|date_format:Y-m-d',
        ]);

        $teacher = auth()->user();
        $attendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('date', $request->date)
          	->where('type', 'Present')
            ->first();

        if(!$attendance){

          return response()->json([
              'code' => 404,
              'status' => false,
              'message' => 'Check-in not found. Please check in first.',
          ], 404);
        }else{

        	$attendance->update([
                'check_out' => $request->check_out,
                'type' => 'Present',
            ]);

            return response()->json([
                'code' => 200,
                'status' => true,
                'message' => 'Check-out successful',
            ], 200);

        }
    }
}
