<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    //
    use SoftDeletes;
    protected $casts = ['deleted_at' => 'datetime'];
    
    protected $table = 'coupon';
    protected $guarded = [];

}
