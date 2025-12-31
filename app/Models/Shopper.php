<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shopper extends Model
{
    protected $fillable = ['user_id','shop_name','shop_description' , 'shop_logo'];

    //user that owns the shop
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    //for the product that sopper has
    public function products(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Product::class);
    }
}
