<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocalSubDistrict extends Model
{
    // use SoftDeletes;
    protected $casts = ['deleted_at' => 'datetime'];

    protected $table = "tb_ro_subdistricts";
    protected $guarded = [];
}
