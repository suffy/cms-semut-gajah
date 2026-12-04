<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShoppingCart extends Model
{
    use SoftDeletes;
    protected $casts = ['deleted_at' => 'datetime'];

    protected $table = "shopping_cart";
    protected $guarded = [];

    public function data_product()
    {
      return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}
