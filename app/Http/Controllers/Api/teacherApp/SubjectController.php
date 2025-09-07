<?php
namespace App\Http\Controllers\Api\teacherApp;

use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Models\TeacherAttendance;
use App\Http\Controllers\Controller;
use App\Models\Shcedule; 
use App\Models\AppNotification;

class SubjectController extends Controller
{
    public function Subjects(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $colors = ['#00B4D31A', '#F8DD88', '#5E5E9D', '#FB644D'];

        $classrooms = $teacher->classrooms()->with('subjects')->where('status', 'active')->get();
        $classroomData = $classrooms->map(function ($classroom)use ($colors) {
            return [
                'id' => $classroom->id,
                'name' => $classroom->name,
                'image' => asset("storage/".$classroom->image), 
                'subjects' => $classroom->subjects->map(function ($subject, $index) use ($colors){
                    $colorIndex = $index % count($colors); 
                    return [
                        'id' => $subject->id,
                        'name' => $subject->name,
                        'color' => $colors[$colorIndex], 
                    ];
                }),
            ];
        });
       
        $scheduleData = Shcedule::where('teacher_id', $teacher->id)
            ->where('nursery_id', $nursery_id)
            ->where('set_date', $request->set_date)
            ->get();

        $schedule = $scheduleData->map(function ($shcedule, $index) use ($colors) {
        $colorIndex = $index % count($colors); 
        return [
            'id' => $shcedule->id,
            'classroom' => $shcedule->classroom->name, 
            'subject' => $shcedule->subject->name, 
            'set_date' => $shcedule->set_date,
            'start_time' => $shcedule->start_time,
            'end_time' => $shcedule->end_time,
            'color' => $colors[$colorIndex], 
        ];
    });

        $attendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('date', $request->set_date)
            ->first();

        if (!$attendance) {
            $check_in = 0;
            $check_out = 0;
        } elseif ($attendance->check_in && !$attendance->check_out) {
            $check_in = 1;
            $check_out = 0;
        } elseif ($attendance->check_in && $attendance->check_out) {
            $check_in = 1;
            $check_out = 1;
        }
      /*	elseif ($attendance->type == 'Absent') {
            $check_in = 1;
            $check_out = 1;
        }*/ else {
            $check_in = 0;
            $check_out = 0;
        }

		
        $notifications = AppNotification::select('id','message','S_Date','E_Date','Stime','Etime')->where('type', 'teacher')
        ->where('nursery_id', $teacher->nursery_id)->latest()->get();

        $data = [
            'classrooms' => $classroomData,
            'schedule' => $schedule,
            'check_in' => $check_in,
            'check_out' => $check_out,
          	'notifications' => $notifications
        ];
        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => $data,
        ], 200);
    }

    public function schedule(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $scheduleData = Shcedule::where('teacher_id', $teacher->id)
            ->where('nursery_id', $nursery_id)
            ->where('set_date', $request->set_date)
            ->get();

        $colors = ['#00B4D31A', '#F8DD88', '#5E5E9D', '#FB644D'];


        $schedule = $scheduleData->map(function ($shcedule, $index) use ($colors) {
            $colorIndex = $index % count($colors);
            return [
                'id' => $shcedule->id,
                'classroom' => $shcedule->classroom->name, 
                'subject' => $shcedule->subject->name, 
                'set_date' => $shcedule->set_date,
                'start_time' => $shcedule->start_time,
                'end_time' => $shcedule->end_time,
                'color' => $colors[$colorIndex], 
            ];
        });
        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => $schedule,
        ], 200);
    }
}
