<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function teacherNotification(Request $request)
    {
        $teacher = auth()->user();

       
        $notifications = AppNotification::where('type', 'teacher')
            ->where('nursery_id', $teacher->nursery_id)
            ->whereDate('E_Date', '>=',Carbon::today())
            ->latest()
            ->get();
      

        return response()->json([
            'code' => 200,
            'status' => true,
            'data' => $notifications,
            'message' => 'Notifications retrieved successfully.',
        ], 200);
    }

    public function parentNotification(Request $request)
    {
        $parent = auth()->user();

       
        $notifications = AppNotification::where('type', 'parent')
            ->where('nursery_id', $parent->nursery_id)
            ->whereDate('E_Date', '>=', Carbon::today()) 
            ->latest()
            ->get();

        return response()->json([
            'code' => 200,
            'status' => true,
            'data' => $notifications,
            'message' => 'Notifications retrieved successfully.',
        ], 200);
    }
}
