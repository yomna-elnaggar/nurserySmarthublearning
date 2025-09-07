<?php
// NotificationController.php

namespace App\Http\Controllers\dashboard\messages;

use App\Models\AppNotification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access chat')) {   
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $teacherNotifications= AppNotification::where('nursery_id',$nursery_id)->where('type','teacher')->get();
            $parentNotifications= AppNotification::where('nursery_id',$nursery_id)->where('type','parent')->get();
        
            foreach ($teacherNotifications as $notification) {
                $notification->Stime = Carbon::createFromFormat('H:i:s', $notification->Stime)->format('h:i A');
                $notification->Etime = Carbon::createFromFormat('H:i:s', $notification->Etime)->format('h:i A');
            }

            foreach ($parentNotifications as $notification) {
                $notification->Stime = Carbon::createFromFormat('H:i:s', $notification->Stime)->format('h:i A');
                $notification->Etime = Carbon::createFromFormat('H:i:s', $notification->Etime)->format('h:i A');
            }
            return view('backend.messages.notifications',compact('teacherNotifications','parentNotifications'));
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function Pstore(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'S_Date' => 'required|date_format:m/d/Y',
            'E_Date' => 'required|date_format:m/d/Y',
            'Stime' => 'required',
            'Etime' => 'required',
        ]);

        $notification =  AppNotification::create([
            'message' => $request->message,
            'S_Date' => \Carbon\Carbon::createFromFormat('m/d/Y', $request->S_Date)->format('Y-m-d'),
            'E_Date' => \Carbon\Carbon::createFromFormat('m/d/Y', $request->E_Date)->format('Y-m-d'),
            'Stime' => $request->Stime,
            'Etime' => $request->Etime,
            'type' => 'parent',
            'nursery_id' => Auth::guard('admin')->user()->nursery_id
        ]);

        return response()->json(['notification' => $notification]);
    }

    public function Tstore(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'S_Date' => 'required|date_format:m/d/Y',
            'E_Date' => 'required|date_format:m/d/Y',
            'Stime' => 'required',
            'Etime' => 'required',
        ]);

        $notification = AppNotification::create([
            'message' => $request->message,
            'S_Date' => \Carbon\Carbon::createFromFormat('m/d/Y', $request->S_Date)->format('Y-m-d'),
            'E_Date' => \Carbon\Carbon::createFromFormat('m/d/Y', $request->E_Date)->format('Y-m-d'),
            'Stime' => $request->Stime,
            'Etime' => $request->Etime,
            'type' => 'teacher',
            'nursery_id' => Auth::guard('admin')->user()->nursery_id
        ]);

      	
      
        return response()->json(['notification' => $notification]);
    }



}
