<?php

namespace App\Http\Controllers\Api;

use App\Models\Welcome;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{
    public function index(){

      $welcome =  Welcome::orderBy('id','DESC')->get();
        
    $success['code'] = 200;
    $success['status'] = true;
    $success['data'] = $welcome;
    $success['message'] = 'success';
    return response()->json($success, 200);
    }

    public function store(Request $request)
    {
        $filePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/Welcome/' . $filename;
            $file->move(public_path('uploads/Welcome'), $filename);
        }
          
            $Welcome = Welcome::create([
                'image'=> $filePath,
                'title' => $request->title,
                'description' => $request->description,
                // 'nursery_id' => Auth::guard('admin')->user()->nursery_id
            ]);
       

        return response()->json(['success' => true]);
    }
}
