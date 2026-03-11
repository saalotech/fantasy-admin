<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Hash;
use App\Models\Admin;
use Validator;
use Session;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class AdminLoginController extends Controller
{
    public function login()
    { 
        if (Session::has('AdminDetail')){
          return view('admin.dashboard');
        } else {
          return view('login');
        }
    }
    public function accessrules() // copied to authcontroller
    {
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Credentials: true");
        header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
        header('Access-Control-Max-Age: 1000');
        header('Access-Control-Allow-Headers: Authorization');
        header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');
    }
      public function logout()
    {
      session()->flush('AdminDetail');
      session()->flush('AdminToken');
      \Cookie::queue(\Cookie::forget('AdminDetail'));
      // session()->forget('admin_email');
      // echo 'working';
    return redirect()->route('login')->with(['status' => 3 ,'message' => 'You are sucessfully logout!']); 
    }
     public function version(){
        $this->accessrules();
        date_default_timezone_set('Asia/Kolkata');
        $findlogin = DB::table('androidversion')->first();

//      echo"<pre>"; print_r($findbanner_notification); die;
        if(!empty($findlogin)){
            $msgg['status'] = $findlogin->version;
            $msgg['point'] = $findlogin->updation_points;
//          echo json_encode(array($msgg));die;
        }else{
            $msgg['status'] = 0;
//          echo json_encode(array($msgg));die;
        }
        $findbanner_notification = DB::table('banner_notification')->get();
        $isLogout = DB::table('logout')->first();
//      $aa = $findbanner_notification->toArray();
        $currentdate = date('Y-m-d');
        $i=0;
        if($isLogout->toLogout == "false"){
            $islogin = false;
        }
        else{
            $islogin = true;
        }
        if(!empty($findbanner_notification)){
            foreach($findbanner_notification as $va){
                if($va->start_date <= $currentdate && $va->end_date >= $currentdate ){
                    $msgg['banner'][$i]['type'] = $va->type;
                    $msgg['banner'][$i]['where_to_show'] = $va->where_to_show;
                    $msgg['banner'][$i]['url'] = $va->url;
                    $msgg['banner'][$i]['image'] = asset('public/banner_notification/'.$va->image);
                }else{
                    $msgg['banner'][$i]['type'] = '';
                    $msgg['banner'][$i]['where_to_show'] = '';
                    $msgg['banner'][$i]['url'] = '';
                    $msgg['banner'][$i]['image'] = '';
                }
                $i++;
            }   
            $msgg['toLogout'] = $islogin;
        }else{
            $msgg['banner'][0]['type'] = '';
            $msgg['banner'][0]['where_to_show'] = '';
            $msgg['banner'][0]['url'] = '';
            $msgg['banner'][0]['image'] = '';
            $msgg['toLogout'] = $islogin;
        }
        return response()->json(array($msgg));
        // echo json_encode(array($msgg));die;
        // return response()->json($msgg);
    }
    public function adminAuthenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
              'email' => "required",
              'password' => 'required',
        ]);
        if ($validator->fails()) {
           $error = $validator->errors()->all()[0];
           return redirect()->back()->with(['status' => 2,'message' => $error]);
        }
        $username = $request->email;
        $password = $request->password;
        $result = Admin::where('email', $username)->first();

        if ($result) {
            // dd($result);
                $adminname = $username;
                $password = $password;
                $hash = $result->password;
                //dd($hash);
                if (password_verify($password, $hash)) {
                   // dd('working');
                   session()->put('AdminDetail', $result);
                   $this->data['header'] = 'Admin Dashboard';
                   $this->data['data'] = $result;
                   return redirect(route('dashboard'))->with($this->data);
                } else {
                    return redirect()->back()->with(['error' => 'Check your Password!','message' => 'Check your Password!']);
                }
        }
        else{
            return redirect()->back()->with(['error' => 'Check your Email or Password!','message' => 'Check your Email or Password!']);
        }
    }
    public function dashboard()
    {
        return view('admin.dashboards.main');
    }
}
