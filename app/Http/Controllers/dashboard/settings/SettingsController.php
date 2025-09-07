<?php

namespace App\Http\Controllers\dashboard\settings;

use App\Http\Controllers\Controller;
use App\Models\Nursery;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Traits\UploadSingleImageTrait;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    use UploadSingleImageTrait;

    public function index()
    {
        if (Auth::guard('admin')->user()->can('access settings')) {
            $authAdmin = Auth::guard('admin')->user();
          	$details = Setting::where('nursery_id', $authAdmin->nursery_id)->first();
          	$nursery = DB::table('nurseries')->where('id', $authAdmin->nursery_id)->first();


            return view('backend.settings.index', compact('nursery','details', 'authAdmin'));
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function StoreUpdate(Request $request)
    {

		
            // if (Auth::guard('admin')->check()) {


            //   	if ($user) {

            //     DB::table('nurseries')->where('id', $user->nursery_id)->update([
            //         'name' => $request->schoolName,
            //         'land_line' => $request->land_line,
            //         'adderss' => $request->Address,
            //         'facebook_link' => $request->fb_link,
            //     ]);
            //     toastr()->closeButton()->addSuccess(trans('message.success'));
            //     return redirect()->back();
            //     }
            // }

            $user = Auth::guard('admin')->user();
                $setting = Setting::updateOrCreate(
                    ['nursery_id' => $user->nursery_id], 
                    [
                        'fullName' => $request->schoolName,
                        'schoolName' => $request->schoolName,
                        'phone' => $request->phone,
                        'land_line' => $request->land_line,
                        'Address' => $request->Address,
                        'facebook_link' => $request->facebook_link,
                        'email' => $request->email,
                        'nursery_id' => $user->nursery_id, 
                    ]
                );

        toastr()->success('Role created successfully.');
        return redirect()->back();
    }

    public function updatePassword(Request $request)
    {

        $validted = $request->validate([
            'password' => ['required', 'confirmed'],
        ]);
        if ($validted) {
            DB::table('admins')->where('id', Auth::guard('admin')->user()->id)->update([
                'password' => Hash::make($request->password),
                'updated_at' => Carbon::now(),

            ]);
            toastr()->closeButton()->addSuccess(trans('message.success'));
            return redirect()->back();
        }
        toastr()->success('created successfully.');
        return redirect()->back();
    }
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $settings = Setting::where('nursery_id', Auth::user()->nursery_id)->first();
        if($request->hasFile('avatar')){

            $pathImg = str_replace('\\', '/', public_path('upload/logo/')) . $settings->logo;
            if (File::exists($pathImg)) {
                File::delete($pathImg);
            }

            $avatarName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('upload/logo'), $avatarName);


            $settings->logo = $avatarName;
            $settings->save();

            return response()->json(['success' => true, 'avatar_url' => asset('upload/logo/' . $avatarName)]);
        }
        else {
            return response()->json(['error' => false]);
        }
    }


}
