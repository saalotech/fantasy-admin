<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
use App\RegisteredUser;
use Session;
use App\Referral;
use Illuminate\Support\Facades\Validator;
use Redirect;
use App\UserReferral;
use App\Affcomm;
use App\Sngldpstusrcomm;

class ReferralController extends Controller
{
    public function index(){
        $rfrllst = Referral::paginate(10);
        return view('admin.referral.referrallist')->with('rfrllst', $rfrllst);
    }

    public function create()
    {
        return view('admin.referral.referral');
    }
     public function referalcreate()
    {
        return view('admin.referral.referral');
    }
    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fstref' => 'required',
            'scndref' => 'required',
            'thrdref' => 'required'
        ]);
        $data = array(
            'fstref' => $request->fstref,
            'scndref' => $request->scndref,
            'thrdref' => $request->thrdref
        );
        Referral::create($data);
        Session::flash('message', 'Successfully added Referral');
        Session::flash('alert-class', 'alert-success');
        return Redirect::route('viewreferal');
    }

    public function destroy($id)
    {
        $id = unserialize(base64_decode($id));
        $series = Referral::where('id', $id)->first();
        if (!empty($series)) {
                Referral::where('id', $id)->delete();
                Session::flash('message', 'Successfully deleted');
                Session::flash('alert-class', 'alert-success');
                return redirect()->route('viewreferal');

            }
        else {
            return redirect()->route('viewreferal')->withErrors('Invalid Id Provided');
        }
    }

    // User Referral System
    public function users(){
        $rfrllst = UserReferral::paginate(50);
        return view('admin.referral.usersreferrallist')->with('rfrllst', $rfrllst);
    }

    
    public function userdestroy($id)
    {
        $id = unserialize(base64_decode($id));
        $series = UserReferral::where('id', $id)->first();
        if (!empty($series)) {
            UserReferral::where('id', $id)->delete();
                Session::flash('message', 'Successfully deleted');
                Session::flash('alert-class', 'alert-success');
                return redirect()->route('usersviewreferal');

            }
        else {
            return redirect()->route('usersviewreferal')->withErrors('Invalid Id Provided');
        }
    }
    public function userRefCreate()
    {
        return view('admin.referral.usrrefcreate');
    }
    public function refstore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'userid' => 'required',
            'fstref' => 'required',
            'scndref' => 'required',
            'thrdref' => 'required'
        ]);
        $data = array(
            'userid' => $request->userid,
            'fstref' => $request->fstref,
            'scndref' => $request->scndref,
            'thrdref' => $request->thrdref
        );
        $series = UserReferral::where('userid', $request->userid)->first();
        if (!empty($series)) {
            UserReferral::where('userid', $request->userid)->delete();
        }
        UserReferral::create($data);
        Session::flash('message', 'Successfully added Referral');
        Session::flash('alert-class', 'alert-success');
        return Redirect::route('usersviewreferal');
    }

    public function forallusers()
    {
        $rfrllst = Affcomm::paginate(10);
        return view('admin.referral.affcommlist')->with('rfrllst', $rfrllst);
    }
    public function affcommdestroy($id)
    {
        $id = unserialize(base64_decode($id));
        $series = Affcomm::where('id', $id)->first();
        if (!empty($series)) {
            Affcomm::where('id', $id)->delete();
                Session::flash('message', 'Successfully deleted');
                Session::flash('alert-class', 'alert-success');
                return redirect()->action('ReferralController@forallusers');

            }
        else {
            return redirect()->action('ReferralController@forallusers')->withErrors('Invalid Id Provided');
        }
    }
    public function depositrefcreate()
    {
        return view('admin.referral.dpstcommcreate');
    }

    public function affcommsave(Request $request)
    {   
        $validator = Validator::make($request->all(), [
            'fstref' => 'required',
            'scndref' => 'required',
            'thrdref' => 'required'
        ]);
        $data = array(
            'fstref' => $request->fstref,
            'scndref' => $request->scndref,
            'thrdref' => $request->thrdref
        );
        Affcomm::create($data);
        Session::flash('message', 'Successfully added Referral');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();
    }

    public function foroneuser()
    {
        $rfrllst = Sngldpstusrcomm::paginate(50);
        return view('admin.referral.userdpstlist')->with('rfrllst', $rfrllst);
    }
    public function foroneuserdpstcomm()
    {
        return view('admin.referral.userdpstcom');
    }
    public function foroneuserdpstcommdestroy($id)
    {   
        $id = unserialize(base64_decode($id));
        $series = Sngldpstusrcomm::where('id', $id)->first();
        if (!empty($series)) {
            Sngldpstusrcomm::where('id', $id)->delete();
                Session::flash('message', 'Successfully deleted');
                Session::flash('alert-class', 'alert-success');
                return redirect()->route('foroneuserdpstcommsave');

            }
        else {
            return redirect()->route('foroneuserdpstcommsave')->withErrors('Invalid Id Provided');
        }
    
    }
    public function foroneuserdpstcommsave(Request $request)
    {   
        $validator = Validator::make($request->all(), [
            'userid' => 'required',
            'fstref' => 'required',
            'scndref' => 'required',
            'thrdref' => 'required'
        ]);
        $data = array(
            'userid' => $request->userid,
            'fstref' => $request->fstref,
            'scndref' => $request->scndref,
            'thrdref' => $request->thrdref
        );
        $series = Sngldpstusrcomm::where('userid', $request->userid)->first();
        if (!empty($series)) {
            Sngldpstusrcomm::where('userid', $request->userid)->delete();
        }
        Sngldpstusrcomm::create($data);
        Session::flash('message', 'Successfully added Referral');
        Session::flash('alert-class', 'alert-success');
        return Redirect::route('foroneuser');
    }

}

    