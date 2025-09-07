<?php
namespace App\Http\Controllers\Api\auth;

use App\Models\Nursery;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

class TeacherLoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = [
            'phone_number' => $request->phone_number,
        ];

        $teacher = Teacher::where('phone_number', $request->phone_number)->first();

        if (!$teacher) {
            $success['code'] = 404;
            $success['status'] = false;
            $success['message'] = 'Teacher not found';
            return response()->json($success, 404);
        }

        $nursery = Nursery::findOrFail($teacher->nursery_id);
        if ( $nursery &&  $nursery->status !== 'active') {
            $success['code'] = 422;
            $success['status'] = false;
            $success['message'] = 'Your nursery is inactive, please check with customer service';
            return response()->json($success, 422);
        }

        if ($teacher->status !== 'active') {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Your account is not active',
            ], 422);
        }

        if ($teacher && $teacher->is_verified == true) {

			$teacher->image = url($teacher->image);
            $teacher->update(['fcm_token' => $request->fcm_token]);
            Auth::guard('teacher')->login($teacher);
            $success['code'] = 200;
            $success['status'] = true;
            $success['token'] = $teacher->createToken('teacher-token', ['role:teacher'])->plainTextToken;
            $success['data'] = $teacher;
            $success['message'] = 'Successful login';

            return response()->json($success, 200);
        }

        // Generate and save the verification code
        $code = mt_rand(100000, 999999);
      	//$code = 111111;
        $teacher->verification_code = $code;
      	$teacher->save();
        $message = "Your verification code is: {$code}";
      	$this->sendSms($teacher->phone_number, $message);


        $success['code'] = 200;
        $success['status'] = true;
        $success['message'] = 'You have received a verification code.' ;

        return response()->json($success, 200);
    }

    public function verificationCode(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|numeric',
            'code' => 'required|numeric',
        ]);

        $teacher = Teacher::where('phone_number', $request->phone_number)->first();
        $nursery = Nursery::findOrFail($teacher->nursery_id);
        if ( $nursery &&  $nursery->status !== 'active') {
            $success['code'] = 422;
            $success['status'] = false;
            $success['message'] = 'Your nursery is inactive, please check with customer service';
            return response()->json($success, 422);
        }

        if ($teacher->status !== 'active') {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Your account is not active',
            ], 422);
        }

        if (!$teacher || $teacher->verification_code != $request->input('code')) {
            $success['code'] = 422;
            $success['status'] = false;
            $success['message'] = 'Invalid verification code';
            return response()->json($success, 422);
        }
        $teacher->update([
            'is_verified' => true,
            'verification_code' => null,
        ]);


        Auth::guard('teacher')->login($teacher); // Use the specific guard here

        //$teacher->tokens()->delete();
		$teacher->image = url($teacher->image);
        $success['code'] = 200;
        $success['status'] = true;
        $success['token'] = $teacher->createToken('teacher-token', ['role:teacher'])->plainTextToken;
        $success['data'] = $teacher;
        $success['message'] = 'Successful login';



        return response()->json($success, 200);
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


    public function logout(Request $request)
    {
        try {
            auth()->user()->tokens()->delete();
 			$success['code'] = 200;
            $success['status'] = true;
            $success['message'] = 'success logout';

            return response()->json($success, 200);
        }catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
