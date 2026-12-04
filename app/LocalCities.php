<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocalCities extends Model
{
    //
    // use SoftDeletes;
    protected $casts = ['deleted_at' => 'datetime'];

    protected $table = "tb_ro_cities";
    protected $guarded = [];
}
