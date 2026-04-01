<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Carbon\Carbon;
use Auth;

class OTPController extends Controller
{
    public function verifyOTP($type, Request $request)
    {

      /*  if($type==1){
            $request->form='1';
        }
        $title = "Verify Mobile Number";
        $class = "danger";
        $message = "Your mobile number is not verfied yet. Kindly check and verify.";
        $type = "warning";
        $mobile = "";
           
        if($request->form == '1'){
            $email = Auth::user()->email;
            $user = User::where('email', $email)->first();
            $minutes = 10;
            if($user){
                // OTP Functionality
                $mobile_otp = rand(1000, 9999);
                
                $client = new \GuzzleHttp\Client();
                
                $url = "http://site.ping4sms.com/api/smsapi?key=ea95c8ae0fe728596c8c377acfa7c759&route=2&sender=MARHME&number=".$user->mobile."&sms=".$mobile_otp." is your Margossa Home verification code. Valid for next ".$minutes." minutes. Please do not share this OTP.&templateid=1207162376237399190";
                $data = $client->get($url);
                $response = $data->getBody();
                
                User::where('email', $email)->update([
                    'mobile_otp' => $mobile_otp,
                    'mobile_otp_expired_at' => date("Y-m-d H:i:s", Carbon::now()->addMinutes($minutes)->timestamp)
                ]);
                // OTP Functionality
                $title = "Enter OTP";
                $class = "success";
                $message = "OTP sent succesfully. Kindly Enter OTP and verify.";
                $type = "verify";
            }else{
                $title = "Verify Mobile Number";
                $class = "danger";
                $message = "Your mobile number is not valid. If its new Kindly register new account.";
                $type = "warning";
            }
        }
            
        if($request->form == '2'){
            $email = $request->email;
            $otp = $request->otp;
            $user = User::where('email', $email)->where('mobile_otp', $otp)->first();
            
            if($user){
                // OTP Expired
                $expired = false;
                if($user->mobile_otp_expired_at < date("Y-m-d H:i:s", Carbon::now()->timestamp)){  
                    $expired = true;
                }
                // OTP Expired

                if(!$expired){
                    User::where('email', $email)->update([
                        'is_mobile_verified' => 'Yes'
                    ]);
                    return redirect(route('customer.profile'))->with([
                        'success' => 'Your Mobile Number Verified Successfully.'
                    ]);
                }else{                                  
                    $title = "OTP Expired";
                    $class = "danger";
                    $message = "Your OTP is expired. Kindly resend and try again.";
                    $type = "warning";
                }

            }else{
                $title = "Enter Valid OTP";
                $class = "warning";
                $message = "Enter valid OTP.";
                $type = "verify";
            }
        }

        return view('auth.otp')->with([
            'title' => $title,
            'class' => $class,
            'type' => $type,
            'mobile' => $mobile,
            'message' => $message
        ]);*/
        return redirect('customer/savings');
    }

    public function addMobile($user_id){
        return view('auth.addMobileNo', compact('user_id'));
    }
    public function saveMobile(Request $request)
    {
        
        User::where('id',$request->id)->update([
            'mobile' => $request->mobile
        ]);

        return redirect(route('verify.otp', [ 'type' => $request->form]));
    }
}
