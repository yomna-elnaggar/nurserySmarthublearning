<?php

namespace App\Http\Controllers\Api\teacherApp;

use App\Models\Policy;
use App\Models\Nursery;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Setting;

class GeneralInfoController extends Controller
{
    public function GeneralInfo(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id =  $teacher ->nursery_id;
        $nursery  = Setting::where('nursery_id', $nursery_id)->first();
        $GeneralInfo = $nursery->only(['schoolName','email', 'Address', 'phone', 'land_line', 'facebook_link']);
        $GeneralInfo['image'] = $nursery->logo ? url('upload/logo/' . $nursery->logo) : null;
        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] = $GeneralInfo;
        $success['message'] = 'success';
        return response()->json($success, 200);
      
    }

    public function Policy(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id =  $teacher ->nursery_id;
        $Policy  = Policy::first();
        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] = $Policy->description;
        $success['message'] = 'success';
        return response()->json($success, 200);
      
    }

    public function ContactUs(Request $request)
{
    $user = auth()->user();
    $nursery_id = $user->nursery_id;

    if ($user->tokenCan('role:teacher')) {
        ContactUs::create([
            'message' => $request->message,
            'teacher_id' => $user->id,
            'nursery_id' => $nursery_id
        ]);
    } elseif ($user->tokenCan('role:parent')) {
        ContactUs::create([
            'message' => $request->message,
            'parent_id' => $user->id,
            'nursery_id' => $nursery_id
        ]);
    } else {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $success = [
        'code' => 200,
        'status' => true,
        'message' => 'The message was sent successfully',
    ];

    return response()->json($success, 200);
}



}
