<?php
namespace App\Http\Controllers\Api\auth;

use App\Models\Kid;
use App\Models\Nursery;
use App\Models\Parents;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

class ParentLoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = [
            'phone_number' => $request->phone_number,
        ];

        // Find parent by phone number
        $Parent = Parents::where('father_phone_number', $request->phone_number)
                         ->orWhere('mother_phone_number', $request->phone_number)
                         ->first();
       //dd(Kid::where('parent_id', 376)->get());
 //  dd($Parent);

        if (!$Parent) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Parent not found',
            ], 404);
        }

        // Check nursery status
        $nursery = Nursery::findOrFail($Parent->nursery_id);
        if ($nursery->status !== 'active') {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Your nursery is inactive, please check with customer service',
            ], 422);
        }

        // Check if parent is verified
        if ($Parent->is_verified) {
            // Find the first active kid
            $activeKid = Kid::where('parent_id', $Parent->id)->where('status', 'active')->first();
    //    dd($activeKid);
            if (!$activeKid) {
                return response()->json([
                    'code' => 422,
                    'status' => false,
                    'message' => 'You cannot log in because none of your children are active',
                ], 422);
            }

            $Parent->image = url($Parent->image);
           $Parent->update(['fcm_token' => $request->fcm_token]);
            Auth::guard('web')->login($Parent);

            return response()->json([
                'code' => 200,
                'status' => true,
                'token' => $Parent->createToken('parent-token', ['role:parent'])->plainTextToken,
                'data' =>  $activeKid->id,
                'message' => 'Successful login',
            ], 200);
        }

        // Generate and send a verification code if parent is not verified
        $code = mt_rand(100000, 999999);
     	//$code = 111111;
        $Parent->verification_code = $code;
        $Parent->save();
        $message = "Your verification code is: {$code}";
      	$this->sendSms($request->phone_number, $message);

        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'You have received a verification code.' ,
        ], 200);
    }


    public function verificationCode(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|numeric',
            'code' => 'required|numeric',
        ]);

        // Find parent by phone number
        $Parent = Parents::where('father_phone_number', $request->phone_number)
                         ->orWhere('mother_phone_number', $request->phone_number)
                         ->first();

        if (!$Parent) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Parent not found',
            ], 404);
        }

        // Check nursery status
        $nursery = Nursery::findOrFail($Parent->nursery_id);
        if ($nursery->status !== 'active') {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Your nursery is inactive, please check with customer service',
            ], 422);
        }

        // Validate verification code
        if ($Parent->verification_code != $request->input('code')) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Invalid verification code',
            ], 422);
        }

        // Update parent verification status
        $Parent->update([
            'is_verified' => true,
            'verification_code' => null,
        ]);

        // Find the first active kid
        $activeKid = Kid::where('parent_id', $Parent->id)->where('status', 'active')->first();
        if (!$activeKid) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'You cannot log in because none of your children are active',
            ], 422);
        }

        Auth::guard('web')->login($Parent);

        return response()->json([
            'code' => 200,
            'status' => true,
            'token' => $Parent->createToken('parent-token', ['role:parent'])->plainTextToken,
            'data' =>  $activeKid->id,
            'message' => 'Successful login',
        ], 200);
    }

    public function logout(Request $request)
    {
        try {
            auth()->user()->tokens()->delete();
 			$success['code'] = 200;
            $success['status'] = true;
            $success['message'] = 'success logout';

            return response()->json($success, 200);
        }catch (\Exception $e) {
            // Log the exception or handle it appropriately
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
  	public function sendSms($phoneNumber, $message)
    {
        try {
            $client = new Client();

            $url = 'https://plus.smssmartegypt.com/api/PlusSMS/SendSMS';
            $response = $client->get($url, [
                'query' => [
                    'username' => 'IREN',
                    'password' => 'Mu@12374',
                    'sendername' => 'Smart Hub',
                    'message' => $message,
                    'mobiles' => $phoneNumber,
                ],
                'verify' => false, // Disable SSL verification if needed
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);

            if (isset($responseBody['type']) && $responseBody['type'] === 'success') {
                return true;
            } else {
                \Log::error('SMS API response error: ' . json_encode($responseBody));
                return false;
            }
        } catch (\Exception $e) {
            \Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

}







