<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class FundController extends Controller
{
    public function paytm(){

    return view('admin.fund.paytm');

}

    public function paytmtable(){
    
        $query = DB::table('transactions')->join('registerusers','transactions.userid','=','registerusers.id')->where('transaction_by','=','paytm')->select('transactions.userid as id','registerusers.username as name','registerusers.mobile as mobile','transactions.transaction_by as transaction','transactions.transaction_id as tid','transactions.created as tdate','transactions.amount as tamt');
        if(request()->has('name')){
            $name = request('name');
            if($name !=""){
                $query->where('name', 'LIKE', '%'.$name.'%');
            }
        }

        if(request()->has('mobile')){
            $mobile = request('mobile');
            if($mobile != ""){
                $query->where('mobile', 'LIKE','%'.$mobile.'%');
            }
        }

        if(request()->has('startdate')){
                $start_date = request('startdate');
                $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('startdate'))));
                if($start_date!=""){
                    $query->whereDate('tdate', '>=',date('Y-m-d h:i:s',strtotime($start_date)));
                }
            }

            if(request()->has('enddate')){
                $end_date = request('enddate');
                if($end_date!=""){
                    $query->whereDate('tdate', '<=',date('Y-m-d H:i:s',strtotime($end_date)));
                }
            }
            

        $data= $query->orderBY('userid','DESC')->get();
        $i=1;$JsonFinal=array();
            if(!empty($data))
            {
                foreach ($data as $fmatch)
                {
                        
                    $data=array(
                        $i,
                        $fmatch->id,
                        $fmatch->name,
                        $fmatch->mobile,
                        $fmatch->transaction,
                        $fmatch->tid,
                        $fmatch->tdate,
                        $fmatch->tamt,
                    ); 
                    $i++;
                    $JsonFinal[]=$data;
                }
            }
            
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function netbanking(){
        return view('admin.fund.netbanking');
    }

    public function netbankingtable(){
        $query = DB::table('transactions')->join('registerusers','transactions.userid','=','registerusers.id')->where('transaction_by','=','nb')->select('transactions.userid as id','registerusers.username as name','registerusers.mobile as mobile','transactions.transaction_by as transaction','transactions.transaction_id as tid','transactions.created as tdate','transactions.amount as tamt');
        if(request()->has('name')){
            $name = request('name');
            if($name !=""){
                $query->where('name', 'LIKE', '%'.$name.'%');
            }
        }

        if(request()->has('mobile')){
            $mobile = request('mobile');
            if($mobile != ""){
                $query->where('mobile', 'LIKE','%'.$mobile.'%');
            }
        }

        if(request()->has('startdate')){
                $start_date = request('startdate');
                $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('startdate'))));
                if($start_date!=""){
                    $query->whereDate('tdate', '>=',date('Y-m-d h:i:s',strtotime($start_date)));
                }
            }

            if(request()->has('enddate')){
                $end_date = request('enddate');
                if($end_date!=""){
                    $query->whereDate('tdate', '<=',date('Y-m-d H:i:s',strtotime($end_date)));
                }
            }
            

        $data= $query->orderBY('userid','DESC')->get();
    $i=1;$JsonFinal=array();
            if(!empty($data))
            {
                foreach ($data as $fmatch)
                {
                        
                    $data=array(
                        $i,
                        $fmatch->id,
                        $fmatch->name,
                        $fmatch->mobile,
                        $fmatch->transaction,
                        $fmatch->tid,
                        $fmatch->tdate,
                        $fmatch->tamt,
                    ); 
                    $i++;
                    $JsonFinal[]=$data;
                }
            }
            
            $jsonFinal1 = json_encode(array('data' => $JsonFinal));
            echo $jsonFinal1;
            die;
    }


    public function card(){
        return view('admin.fund.card');
    }
    public function cardtable()
    {
        $query = DB::table('transactions')->join('registerusers','transactions.userid','=','registerusers.id')->where('transaction_by','=','cc')->orWhere('transaction_by','=','DC')->select('transactions.userid as id','registerusers.username as name','registerusers.mobile as mobile','transactions.transaction_by as transaction','transactions.transaction_id as tid','transactions.created as tdate','transactions.amount as tamt');
    if(request()->has('name')){
        $name = request('name');
        if($name !=""){
            $query->where('name', 'LIKE', '%'.$name.'%');
        }
    }

    if(request()->has('mobile')){
        $mobile = request('mobile');
        if($mobile != ""){
            $query->where('mobile', 'LIKE','%'.$mobile.'%');
        }
    }

    if(request()->has('startdate')){
            $start_date = request('startdate');
            $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('startdate'))));
            if($start_date!=""){
                $query->whereDate('tdate', '>=',date('Y-m-d h:i:s',strtotime($start_date)));
            }
        }

        if(request()->has('enddate')){
            $end_date = request('enddate');
            if($end_date!=""){
                $query->whereDate('tdate', '<=',date('Y-m-d H:i:s',strtotime($end_date)));
            }
        }
        

    $data= $query->orderBY('userid','DESC')->get();
$i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                    
                $data=array(
                    $i,
                    $fmatch->id,
                    $fmatch->name,
                    $fmatch->mobile,
                    $fmatch->transaction,
                    $fmatch->tid,
                    $fmatch->tdate,
                    $fmatch->tamt,
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function upi(){
        return view('admin.fund.upi');
    }   


    public function upitable(){
        $query = DB::table('transactions')->join('registerusers','transactions.userid','=','registerusers.id')->where('transaction_by','=','upi')->select('transactions.userid as id','registerusers.username as name','registerusers.mobile as mobile','transactions.transaction_by as transaction','transactions.transaction_id as tid','transactions.created as tdate','transactions.amount as tamt');
    if(request()->has('name')){
        $name = request('name');
        if($name !=""){
            $query->where('name', 'LIKE', '%'.$name.'%');
        }
    }

    if(request()->has('mobile')){
        $mobile = request('mobile');
        if($mobile != ""){
            $query->where('mobile', 'LIKE','%'.$mobile.'%');
        }
    }

    if(request()->has('startdate')){
            $start_date = request('startdate');
            $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('startdate'))));
            if($start_date!=""){
                $query->whereDate('tdate', '>=',date('Y-m-d h:i:s',strtotime($start_date)));
            }
        }

        if(request()->has('enddate')){
            $end_date = request('enddate');
            if($end_date!=""){
                $query->whereDate('tdate', '<=',date('Y-m-d H:i:s',strtotime($end_date)));
            }
        }
        

        $data= $query->orderBY('userid','DESC')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                    
                $data=array(
                    $i,
                    $fmatch->id,
                    $fmatch->name,
                    $fmatch->mobile,
                    $fmatch->transaction,
                    $fmatch->tid,
                    $fmatch->tdate,
                    $fmatch->tamt,
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function report(){
        return view('admin.fund.report');
    }
    
    public function reporttable(Request $request){
        $columns = array(
            0 => 'id',
            1 => 'userid',
            2 => 'status',
            3 => 'paymentmethod',
            4 => 'amount',
            5 => 'orderid',
            6 => 'returnid',
            7 => 'created_at',
        );
       $limit = $request->input('length');
       $start = $request->input('start');
       $order = $columns[$request->input('order.0.column')];
       $dir = $request->input('order.0.dir');
       $query =DB::table('paymentprocess')->join('registerusers','paymentprocess.userid','=','registerusers.id')->select('paymentprocess.*','registerusers.username as name','registerusers.id as uid','registerusers.mobile as mobile');
     // echo '<pre>';print_r($name);die;
      if(request()->has('name')){
            $name=request('name');
            if($name!=""){
                $query->where('registerusers.username', 'LIKE', '%'.$name.'%');
            }
        }
        if(request()->has('startdate')){
            $startdate=request('startdate');
            $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('startdate'))));
            if($start_date!=""){
                $query->whereDate('paymentprocess.created_at', '>=',date('Y-m-d h:i:s',strtotime($start_date)));
            }
        }
        if(request()->has('enddate')){
            $end_date = request('enddate');
            if($end_date!=""){
                $query->whereDate('paymentprocess.created_at', '<=',date('Y-m-d H:i:s',strtotime($end_date)));
            }
        }
        if(request()->has('mobile')){
            $mobile=request('mobile');
            if($mobile!=""){
                $query->where('registerusers.mobile','LIKE', '%'.$mobile.'%');
            }
        }
         $totalTitles = $query->count();
        $totalFiltered = $totalTitles;
        $titles =$query->offset($start)->limit($limit)->orderBy('paymentprocess.created_at', 'desc')->get();
        $data = array(); 
        if (!empty($titles)) {
            $data = array();
            $count = 1;
            foreach ($titles as $title){
                $nestedData['s_no'] = $count;
                $nestedData['id'] = $title->uid;
                $nestedData['status'] = $title->status;
                $nestedData['name'] = $title->name;
                $nestedData['mobile'] = $title->mobile;
                $nestedData['paymentmethod'] = $title->paymentmethod;
                $nestedData['amount'] = $title->amount;
                $nestedData['orderid'] = $title->orderid;
                $nestedData['returnid'] = $title->returnid;
                
                $data[] = $nestedData;
                $count++;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalTitles),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }
}
