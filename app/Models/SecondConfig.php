<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SecondConfig extends Model
{
    protected $table = 'second_config';
    protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;

}
