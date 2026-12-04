<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model

{

    protected $casts = ['deleted_at' => 'datetime'];

    protected $table = "social_media";
    protected $guarded = [];


}
