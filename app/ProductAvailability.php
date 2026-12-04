<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductAvailability extends Model
{
    protected $casts = ['deleted_at' => 'datetime'];

    protected $table = "product_availability";
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function mapping_site()
    {
        return $this->belongsTo('App\MappingSite', 'id', 'site_code');
    }
}
