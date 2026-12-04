<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PromoSku extends Model
{
    protected $table = "promo_skus";
    protected $guarded = [];

    public function promo()
    {
        return $this->belongsTo('App\Promo', 'promo_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}
