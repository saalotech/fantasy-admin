<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payoutbank;
use App\Models\Admin;
use Validator,DB;

class AdminController extends Controller
{
    public function crckt(){
        $alldata = DB::table('dashboardstable')->first();
        return view('admin.dashboards.index',compact('alldata'));
    }
}
