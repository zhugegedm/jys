<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class FrenchCurrency extends Model
{
    protected $table = 'french_currency';
    protected $primaryKey = 'id';
    protected $guarded = [];


    public function payment()
    {
        return $this->hasOne(Payment::class, 'currency', 'id');
    }
}
