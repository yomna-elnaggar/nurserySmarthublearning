<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Admin;
use App\Models\Nursery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function profile()
    {
    
        $authAdmin = Auth::guard('admin')->user();

        return view('backend.profile.index', compact( 'authAdmin'));
   
    }

    public function update(Request $request)
    {
        $authAdmin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,' . $authAdmin->id,
            'phone_number' => 'required|string|max:15',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        $nursery= Nursery::findOrFail($authAdmin->nursery_id);
        
        $authAdmin->name = $request->name;
        $authAdmin->email = $request->email;
        $authAdmin->phone_number = $request->phone_number;
       
        if ($request->filled('password')) {
            if( $authAdmin->hasRole('SuperAdmin')) {
                $nursery->update([
                    'email' => $request->email,
                    'password' => $request->password,
                ]);

            }
            $authAdmin->password = bcrypt($request->password);
        }

        $authAdmin->save();
      	
      if($authAdmin->is_owner == 1){
        $nursery->update([
          
          'email' => $authAdmin->email,
          'password' => $request->filled('password') ? $request->password :  $nursery->password
          
        ]);
        
      }

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }


    public function updateImage(Request $request,$id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $admin = Admin::findOrFail($id);
        if($request->hasFile('image')){

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'upload/admin/' . $filename;
            $file->move(public_path('upload/admin'), $filename);

            $admin->image = $filePath;
            $admin->save();

            return response()->json(['success' => true, 'image_url' => url($admin->image)]);
        }
        else {
            return response()->json(['error' => false]);
        }
    }

    public function markAsRead()
    {
        auth()->guard('admin')->user()->unreadNotifications->markAsRead();

        return response()->json(['status' => 'success']);
    }

    public function clearAll()
    {
        auth()->guard('admin')->user()->notifications()->delete();
        return response()->json(['status' => 'success']);
    }

}
