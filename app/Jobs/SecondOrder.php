<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\SecondConfig;
use App\Models\SecondContract;
use App\Models\UserWallet;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class SecondOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    private $transaction;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $transaction = $this->transaction;
        //订单详情
        $order = SecondContract::where(['id'=>$transaction['id']])->first();
        if ($order->close_status == 1) return true;

        //获取币种价格
        $cache_data = Cache::store('redis')->get('market:' . strtolower($order->symbol) . '_detail');
        if(empty($cache_data)){
            $endPrice = $order->open_price;
        }else{
            //当前价格
            $endPrice = floatval($cache_data['close']);
        }
     
  
        if($order->control_status != 0){
            $endPrice = $this->risk($order, $endPrice);
        }


        try {
            // 启动事务
            DB::beginTransaction();
            bcscale(4);
            //买涨
            if($order->direction == 1){
                //买涨
                $iswin = bccomp($endPrice, $order->open_price);
            }else{
                //买跌
                $iswin = -1 * bccomp($endPrice, $order->open_price);
            }
            
            //盈利亏损金额
            $estimate_profit = explode("/",$order->estimate_profit);
            
            $winPrice = $estimate_profit[0];
            $lossPrice = $estimate_profit[1];

            switch ($iswin){
                //无效
                case 0:
                    $yingli = 0;
                    //平仓处理订单
                    $order->status = 0;
                    $order->close_status = 1;
                    $order->close_price = $endPrice;
                    $order->profit = $yingli;
                    $order->close_time = date('Y-m-d H:i:s',time());
                    $order->updated_time = date('Y-m-d H:i:s',time());
                    break;
                //盈利
                case 1:
                    $yingli = $winPrice;
                    //平仓处理订单
                    $order->status = 1;
                    $order->close_status = 1;
                    $order->close_price = $endPrice;
                    $order->profit = $yingli;
                    $order->close_time = date('Y-m-d H:i:s',time());
                    $order->updated_time = date('Y-m-d H:i:s',time());
                    break;
                //亏损
                case -1:
                    $yingli = -$lossPrice;
                    //平仓处理订单
                    $order->status = -1;
                    $order->close_status = 1;
                    $order->close_price = $endPrice;
                    $order->profit = $yingli;
                    $order->close_time = date('Y-m-d H:i:s',time());
                    $order->updated_time = date('Y-m-d H:i:s',time());
                    break;
                default:
                    return true;
                    break;
            }
            $order->save();
            //查询钱包余额
            $balance = UserWallet::where('user_id', $order->user_id)->where('coin_id',1)->value('usable_balance');
            //返还钱包余额 = (下单金额 - 手续费 + 收益)
            UserWallet::where('user_id',$order->user_id)->where('coin_id',1)->increment('usable_balance', $order->price - $order->service_charge + $yingli);
            $userWalletLog = new \App\Models\UserWalletLog();
            $userWalletLog->user_id = $order->user_id;
            $userWalletLog->account_type = 1; 
            $userWalletLog->coin_id = 1; 
            $userWalletLog->coin_name = "USDT";
            $userWalletLog->rich_type = "usable_balance";
            $userWalletLog->amount = $order->price - $order->service_charge + $yingli;
            $userWalletLog->log_type = "second_contract_settlement";
            $userWalletLog->before_balance = $balance;
            $userWalletLog->after_balance = bcadd($balance, $order->price - $order->service_charge + $yingli, 6);
            $userWalletLog->ts = time();
            $userWalletLog->save();

            DB::commit();
        }catch (\Exception $e){
            // 回滚事务
            DB::rollback();
            info($e);
            return false;
        }
        return true;
    }
    
    
    
    
    // 风控
    protected function risk($order,$close_price)
    {
        bcscale(4);

        //涨还是跌
        $iswin = bccomp($close_price, $order->open_price);


        // 控赢
        if ($order->control_status == 1) {
            if ($order->direction == 1) {
                if($iswin <= 0){
                    // 买涨
                    $close_price = bcadd($order->open_price, bcmul(1 / pow(10, 4), mt_rand(1, 10)));
                }
            } else {
                if($iswin >= 0){
                    // 买跌
                    $close_price = bcsub($order->open_price, bcmul(1 / pow(10, 4), mt_rand(1, 10)));
                }
            }
        }

        // 控输
        if ($order->control_status == -1) {
            // if ($iswin >= 0) {
            //     if ($order->direction == 1) {
            //         // 买涨
            //         $close_price = bcsub($order->open_price, bcmul(1 / pow(10, 4), mt_rand(1, 10)));
            //     } else {
            //         // 买跌
            //         $close_price = bcadd($order->open_price, bcmul(1 / pow(10,4), mt_rand(1, 10)));
            //     }
            // }
            if ($order->direction == 1) {
                if($iswin >= 0){
                    // 买涨
                    $close_price = bcsub($order->open_price, bcmul(1 / pow(10, 4), mt_rand(1, 10)));
                }
            } else {
                if($iswin <= 0){
                    // 买跌
                    $close_price = bcadd($order->open_price, bcmul(1 / pow(10, 4), mt_rand(1, 10)));
                }
            }
        }
     
        
        // $log_file = 'text.txt';
        // $put = [
        //     'control_status'=>$order->control_status,
        //     'open_price'=>$order->open_price,
        //     'close_price'=>$close_price,
        //     'direction'=>$order->direction,
        //     'is_win'=>$iswin
        // ];
        // file_put_contents($log_file, date('Y-m-d H:i:s') . ': ' . json_encode($put,true) . "\n", FILE_APPEND);

        return $close_price;
    }    
}
