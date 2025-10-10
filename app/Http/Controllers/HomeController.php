<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HomeController extends Controller
{

    public function kline(){
        return view('kline');
    }

    public function data(Request $request){
        $date = '2020-07-19 00:00:00';
        $temp = DB::table('data_stai')
            ->selectRaw('datetime,Open,High,Low,Close')
            ->orderBy('datetime')
            ->where('datetime','>', $date)
            ->where('is_1min', 1)
            //->limit(14400)
            ->get();
        $data = [];
        foreach ($temp as $item){
            $index = [];
            $item->datetime = strtotime($item->datetime)*1000;
            foreach ($item as $kk){
                $index[] = $kk;
            }
            $data[] = $index;
        }
        return response()->jsonp($request->callback,$data);
    }
    
    
    public function hint(Request $request){
        //充值记录
        $recharge = DB::table('recharge_manual')->where('status',0)->count();
        
        //提现记录
        $withdraw = DB::table('user_wallet_withdraw')->where('status',0)->count();
        
        //秒合约订单记录
        $miao = DB::table('second_contract')->where('close_status',0)->count();
        
        
        //实名
        $shiming = DB::table('user_auth')->where('status',1)->count();
     
        return json_encode(["code"=>200,"msg"=>"获取成功","recharge"=>$recharge,"withdraw"=>$withdraw,"miao"=>$miao,'shiming'=>$shiming]);
    }
}
