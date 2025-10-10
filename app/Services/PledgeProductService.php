<?php

namespace App\Services;


use App\Exceptions\ApiException;
use App\Models\PledgeOrder;
use App\Models\PledgeProduct;
use App\Models\UserWallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PledgeProductService
{
    public function getProduct($id)
    {
        $user     = auth('api')->user();
        $is_login = false;
        $data     = PledgeProduct::query()->where(['id' => $id, 'status' => 1])->first();
        if ($data) {
            $data['cover']      = getFullPath($data['cover']);
            $data['spread_img'] = getFullPath($data['spread_img']);
            $data['can_buy'] = false;
            if (isset($user->user_id)) {
                $is_login   = true;
                $userWallet = (new UserWalletService())->withdrawalBalance($user->user_id,
                    ['coin_name' => $data['coin_name']]);
                $count = PledgeOrder::query()->where(['user_id' => $user->user_id, 'product_id' => $data['id']])->count();
                if($count < $data['can_buy_num']){
                    $data['can_buy'] = true;
                }
            }
            $data['is_login'] = $is_login;
            $data['coin_num'] = $userWallet->original['data']['usable_balance'] ?? 0;
        } else {
            $data = [];
        }
        return $data;
    }

    public function getProductList()
    {
        $user = auth('api')->user();
        $data = PledgeProduct::query()->where(['status' => 1])->get();
        $data = $data->map(function ($item, $key) use ($user) {
            $item['cover']      = getFullPath($item['cover']);
            $item['spread_img'] = getFullPath($item['spread_img']);
            $item['can_buy'] = false;
            if (isset($user->user_id)) {
                $count = PledgeOrder::query()->where(['user_id' => $user->user_id, 'product_id' => $item['id']])->count();
                if($count < $item['can_buy_num']){
                    $item['can_buy'] = true;
                }
            }
            return $item;
        })->toArray();
        return $data;
    }

    public function getOrder($user, $id)
    {
        $data = PledgeOrder::query()->where(['id' => $id, 'user_id' => $user['user_id']])->first();
        if ($data) {
            //$data['status'] = PledgeOrder::$statusMap[$data['status']];
            $data['end_time'] = Carbon::parse($data['created_at'])->addDays($data['cycle']+1)->toDateString().' 00:00:00';
            $data['product_name'] = PledgeProduct::query()->where('id',$data['product_id'])->value('name');
        } else {
            $data = [];
        }
        return $data;
    }

    public function getOrderList($user)
    {
        $limit = request()->input('limit') ?? 15;
        $data  = PledgeOrder::query()->where(['user_id' => $user['user_id']])->orderByDesc('id')->simplePaginate($limit);
        $data  = $data->map(function ($item, $key) {
            //$item['status'] = PledgeOrder::$statusMap[$item['status']];
            $item['end_time'] = Carbon::parse($item['created_at'])->addDays($item['cycle']+1)->toDateString().' 00:00:00';
            $item['product_name'] = PledgeProduct::query()->where('id',$item['product_id'])->value('name');
            return $item;
        })->toArray();
        return $data;
    }

    public function buyProduct($user, $params)
    {
        $params['num'] = PriceCalculate($params['num'], '*', 1, 4);

        $product = PledgeProduct::query()->where(['id' => $params['id'], 'status' => 1])->first();
        if (blank($product)) {
            throw new ApiException('产品错误');
        }

        if ($product->min_amount > $params['num'] || $product->max_amount < $params['num']) {
            throw new ApiException('可买数量超出限制');
        }

        $wallet = UserWallet::query()->where(['user_id' => $user->user_id, 'coin_id' => $product->coin_id])->first();
        if (blank($wallet)) {
            throw new ApiException('钱包类型错误');
        }

        $count = PledgeOrder::query()->where(['user_id' => $user->user_id, 'product_id' => $params['id']])->count();
        if($count >= $product->can_buy_num){
            throw new ApiException('超出可购买次数');
        }

        $balance = $wallet->usable_balance;
        if ($balance < $params['num']) {
            throw new ApiException('余额不足');
        }

        DB::beginTransaction();
        try {
            $reward = PriceCalculate($params['num'], '*', ($product->rate / 100), 4);
            //创建订单
            $order_data = [
                'user_id'    => $user['user_id'],
                'order_no'   => get_order_sn('ZY'),
                'product_id' => $product->id,
                'coin_id'    => $product->coin_id,
                'coin_name'  => $product->coin_name,
                'cycle'      => $product->cycle,
                'rate'       => $product->rate,
                'num'        => $params['num'],
                'reward'     => $reward,
                'total'      => $params['num'] + $reward,
                'status'     => 1,
            ];

            $order = PledgeOrder::query()->create($order_data);

            //扣除用户可用资产 冻结
            $user->update_wallet_and_log($wallet['coin_id'], 'usable_balance', -$params['num'],
                UserWallet::asset_account, 'buy_pledge_product');
            $user->update_wallet_and_log($wallet['coin_id'], 'freeze_balance', $params['num'],
                UserWallet::asset_account, 'buy_pledge_product');

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ApiException($e->getMessage());
        }
        return $order;
    }
}
