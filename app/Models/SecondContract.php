<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SecondContract extends Model
{
    protected $table = 'second_contract';
    protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;
    
    protected $appends = ['server_time'];
    
    public function getPriceAttribute($value) {
        return floatval($value);    
    }
    
    public function getOpenPriceAttribute($value) {
        return floatval($value);    
    }
    
    public function getClosePriceAttribute($value) {
        return floatval($value);    
    }
    
    public function getServiceChargeAttribute($value) {
        return floatval($value);    
    }
    
    public function getProfitAttribute($value) {
        return floatval($value);    
    }
    
    public function getServerTimeAttribute($value) {
        return date("Y-m-d H:i:s");
    }

    
    
}
