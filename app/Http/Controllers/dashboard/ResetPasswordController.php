<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class ResetPasswordController extends Controller
{
    public function showResetForm(Request $request, $token = null)
  {
       //dd($token);
      return view('backend.login.resetPassword')->with([
          'token' => $token,
          'email' => $request->email
      ]);
  }

  public function reset(Request $request)
  {
      $request->validate([
          'email' => 'required|email',
          'password' => 'required|confirmed|min:8',
          'token' => 'required|string' 
      ]);

      // Reset the password
      $status = Password::broker('admins')->reset(
          $request->only('email', 'password', 'password_confirmation', 'token'),
          function ($admin, $password) {
              $admin->forceFill([
                  'password' => Hash::make($password),
              ])->save();
          }
      );

      if ($status === Password::PASSWORD_RESET) {
      
          return redirect()->route('login')->with('success', 'Password changed successfully.');
      } else {
          return back()->withErrors(['email' => __($status)]);
      }
  }


}
