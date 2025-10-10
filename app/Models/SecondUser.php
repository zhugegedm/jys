<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SecondUser extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $guarded = [];

}
