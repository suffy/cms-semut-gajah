<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Otp extends Model
{
    protected $casts = ['verified_at' => 'datetime', 'valid_until' => 'datetime'];
    
    protected $table = 'otp';
    protected $guarded = [];

}
