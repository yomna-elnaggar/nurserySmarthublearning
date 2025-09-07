<?php

namespace App\Http\Controllers\Api\parentApp;

use App\Models\Kid;
use App\Models\Report;
use App\Models\Shcedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB; // Import DB facade
use App\Models\AppNotification;

class HomeController extends Controller
{
    public function kid(Request $request)
    {
        $request->validate([
            'kid_id' => 'required|numeric',
            'set_date' => 'required|date',
        ]);

        $Parent = auth()->user();
        $nursery_id = $Parent->nursery_id;
        $kid = Kid::findOrFail($request->kid_id);

        $kidData = [
            'name' => $kid->name,
            'image' => url($kid->image),
        ];

        if ($kid->classroom_id != null) {
            $scheduleData = Shcedule::where('classroom_id', $kid->classroom_id)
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
        }
       
        $totalRecords = $kid->kidAttendances()->count();
        $presentRecords = $kid->kidAttendances()->where('type', 'Present')->count();
        $presentPercentage = $totalRecords > 0 ? round(($presentRecords / $totalRecords) * 100) : 0;

        $totalReports = Report::where('kid_id', $kid->id)->count();

        $extremelyActiveCount = Report::where('kid_id', $kid->id)
                                      ->where('activity', 'Extremely Active')
                                      ->count();
        $lightlyActiveCount = Report::where('kid_id', $kid->id)
                                     ->where('activity', 'Lightly Active')
                                     ->count();
        $moderatelyActiveCount = Report::where('kid_id', $kid->id)
                                        ->where('activity', 'Moderately Active')
                                        ->count();

        $extremelyActivePercentage = $totalReports > 0 ? round(($extremelyActiveCount / $totalReports) * 100) : 0;
        $lightlyActivePercentage = $totalReports > 0 ? round(($lightlyActiveCount / $totalReports) * 100) : 0;
        $moderatelyActivePercentage = $totalReports > 0 ? round(($moderatelyActiveCount / $totalReports) * 100) : 0;

        $averageActivityPercentage = $totalReports > 0 ? round(($extremelyActivePercentage + $lightlyActivePercentage + $moderatelyActivePercentage) / 3) : 0;

        $totalFoodManagement = Report::where('kid_id', $kid->id)
            ->whereNotNull('food_management')
            ->count(); 

        $totalFoodManagementIndexes = Report::where('kid_id', $kid->id)
            ->whereNotNull('food_management')
            ->select(DB::raw('SUM(JSON_LENGTH(food_management)) as total_indexes'))
            ->value('total_indexes'); 

        $FoodManagementPercentage = $totalFoodManagement > 0 ? round(($totalFoodManagementIndexes / ($totalFoodManagement * 3)) * 100) : 0;
      
      	$notifications = AppNotification::select('id','message','S_Date','E_Date','Stime','Etime')->where('type', 'parent')
        ->where('nursery_id', $Parent->nursery_id)->latest()->get();

        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] = [
            'kid' => $kidData,
            'schedule' => $schedule ?? null,
            'attendance_percentage' => $presentPercentage,
            'activity' => $averageActivityPercentage,
            'food' => $FoodManagementPercentage ,
          	'notifications'=> $notifications
        ];
        $success['message'] = 'success';

        return response()->json($success, 200);
    }

    public function schedule(Request $request)
    {
        $request->validate([
            'kid_id' => 'required|numeric',
            'set_date' => 'required|date',
        ]);
        
        $Parent = auth()->user();
        $nursery_id = $Parent->nursery_id;
        $kid = Kid::findOrFail($request->kid_id);

        $colors = ['#00B4D31A', '#F8DD88', '#5E5E9D', '#FB644D'];
        $scheduleData = Shcedule::where('classroom_id', $kid->classroom_id)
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
        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => $schedule,
        ], 200);
    }
}
