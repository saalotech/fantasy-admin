<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use File;
use Auth;
use Illuminate\Support\Facades\Validator;


class ChangepasswordController extends Controller
{
    public function admin_changepassword()
    {
        return view('change_password.change_password');
    }

    public function changepassword_action(Request $request)
    {
        $this->validate($request,[
            'email' => 'required|email',
        ]);
        $input = $request->all();
        $email = Auth::user()->email;
        if($email == $input['email'])
        {   
            $code = $input['rand_code'] = rand(100000,999999);
            $token['rand_code'] = $input['rand_code'];
            
            $to      = $input['email'];
            $subject = 'Password Recovery';
            $message = 'Hello  <br>';
            $message.= 'OTP to change your password is'.$token['rand_code'];
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers.= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= 'From: Sports Inning ' . "\r\n" .
                'Reply-To: Sports Inning ' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
             
            DB::table('users')->where('id',Auth::user()->id)->update($token);
            mail($to, $subject, $message, $headers);
            // echo $message; die; 
            echo "1"; die;
        }else{
            echo 2; die;
        }
    }

    public function recovery_password(Request $request)
    {
        $input = $request->all();
        $check = DB::table('users')->where('rand_code',$input['otp'])->first();
        if(!empty($check))
        {
            $email = $check->email;
            $data['rand_code'] = $check->rand_code = "";
            DB::table('users')->where('email',$email)->update($data);
            echo 1; die;
        }else{
            echo 2; die;
        }
        
    }

    public function recovery_password_action(Request $request)
    {
        $input = $request->all();
        $item = auth()->attempt([
            'email'    => Auth::user()->email,
            'password' => $request->opassword
        ]);
        if(empty($item)){
            echo 1; die;
        }
        if($input['npassword'] != $input['cpassword'])
        {
            echo 2; die;
        }else{
            $check = DB::table('users')->where('email',$input['email'])->first();
            
            if(!empty($check)){
                $password['password'] = bcrypt($input['npassword']);
                DB::table('users')->where('email',$input['email'])->update($password);
                echo"3"; die;
            }else{
                return redirect()->back()->with('danger','Not your email address.');
            }           
        }
    }
}
