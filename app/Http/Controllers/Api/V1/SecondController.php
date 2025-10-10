<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SecondConfig;
use App\Models\SecondContract;
use App\Models\UserWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

//秒合约交易
class SecondController extends ApiController
{
    

    /**
     * 获取秒合约配置
     */ 
     public function configList(){
         $config = SecondConfig::where('status',1)->get();
         
         return response()->json(['code' => 200, 'message' => __('success'),'rows' => $this->changeHump(json_decode($config,true)),'total'=>count($config)]);
     }
     
     /**
      * 获取秒合约交易记录
      */
     public function contractList(Request $request){
         $closeStatus = $request->get('closeStatus',0);
         $user = $this->current_user();
         $order = SecondContract::where('close_status',$closeStatus)->where('user_id',$user->user_id)->orderBy('id','desc')->get();
         return response()->json(['code' => 200, 'message' => __('success'),'rows' => $this->changeHump(json_decode($order,true)),'total'=>count($order)]);
     } 
     
     /**
      * 秒合约下单
      */ 
     public function secondAdd(Request $request){
        try {
            $user = $this->current_user();
            $this->lockName = lock($request->route()->getActionName() . $user->user_id);                                    //获取锁
            if ($this->lockName === false) {
                return $this->error(0,'The system is busy');
            }
            if ($res = $this->verifyField($request->all(),[
                'seconds' => 'required',
                'direction' => 'required',
                'price' => 'required|gt:0',
                'symbol' => 'required',
            ])) return $res;
            $seconds = $request->get('seconds',60);
            $direction = $request->get('direction',1);
            $price = $request->get('price',0);
            $symbol = $request->get('symbol','BTCUSDT');
            $user = $this->current_user();
            if ($user->user_auth_level === 0) {
                return $this->error(0,'Please use your real name first');
            }
            DB::beginTransaction();
            //查询钱包余额
            $balance = UserWallet::where('user_id',$user->user_id)->where('coin_id',1)->value('usable_balance');
            if($balance < $price){
                return $this->error(0,'Insufficient balance');
            }
            $cache_data = Cache::store('redis')->get('market:' . strtolower($symbol) . '_detail');
            if(empty($cache_data)){
                return $this->error(0,'The currency parameter is wrong');
            }
            //查询秒合约配置信息
            $config = SecondConfig::where('seconds',$seconds)->where('status',1)->first();
            if($config['min_amount'] > $price){
                return $this->error(0,'The minimum order amount is '.$config['min_amount'].'USDT');
            }
            //扣除余额
            UserWallet::where('user_id',$user->user_id)->where('coin_id',1)->decrement('usable_balance', $price);
            //写入资产明细
            $userWalletLog = new \App\Models\UserWalletLog();
            $userWalletLog->user_id = $user->user_id;
            $userWalletLog->account_type = 1; 
            $userWalletLog->coin_id = 1; 
            $userWalletLog->coin_name = "USDT";
            $userWalletLog->rich_type = "usable_balance";
            $userWalletLog->amount = $price;
            $userWalletLog->log_type = "second_contract";
            $userWalletLog->before_balance = $balance;
            $userWalletLog->after_balance = bcsub($balance, $price, 6);
            $userWalletLog->ts = time();
            $userWalletLog->save();
            //手续费
            $fee = sprintf("%.4f",$config->charge_rate * $price);
            //生成记录
            $data = [
                'user_id'=>$user->user_id,
                'user_name'=>$user->username,
                'order_no'=>get_order_sn('SO'),
                'symbol'=>$symbol,
                'price'=>$price,
                'seconds'=>$seconds,
                'direction'=>$direction,
                'open_price'=>$cache_data['close'],
                'control_status'=>$user->control_status,
                'service_charge'=>$fee,
                'estimate_profit'=>sprintf("%.4f",$config->profit_rate * $price /100 - $fee) . "/" . sprintf("%.4f",$config->loss_rate * $price /100 - $fee),
                'created_time'=>date('Y-m-d H:i:s',time())
            ];
            $result = SecondContract::insertGetId($data);
            if($result){
                $data['id'] = $result;
                \App\Jobs\SecondOrder::dispatch($data)->delay(Carbon::now()->addSeconds($seconds - 2))->onQueue('SecondOrder');
                DB::commit();
            }
            $data['serverTime'] = date('Y-m-d H:i:s',time());
            return $this->success('Success',$this->changeHump($data));
        } catch (Exception $e) {
            DB::rollback();
            return $this->error(0,$e->getMessage());
        }            
     } 
     
     
      
      
     
     
     
    //转换驼峰(只转key,value数字的话,加0)
    public function changeHump($params)
    {
        if (is_array($params)) {
            foreach ($params as $key=>$value){
                unset($params[$key]);
                $params[$this->convertUnderline($key)] = is_array($value)?$this->changeHump($value):$value;
                
                if(is_numeric($params[$this->convertUnderline($key)])){
                    $params[$this->convertUnderline($key)] += 0;
                }
            }
        }
        return $params;
    }
    
    
    public function convertUnderline($str)
    {
        return  preg_replace_callback('/([-_]+([a-z]{1}))/i', function ($matches) {return strtoupper($matches[2]);}, $str);
    }
}
