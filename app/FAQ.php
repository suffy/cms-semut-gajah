<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FAQ extends Model
{
    use SoftDeletes;
    protected $casts = ['deleted_at' => 'datetime'];

    protected $table = "faqs";
    protected $guarded = [];

}
