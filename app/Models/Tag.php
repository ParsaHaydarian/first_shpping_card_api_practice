<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['product_id' , 'name'];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
