<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'shopper_id',
        'name',
        'image',
        'images',
        'price' ,
        'discount' ,
        'price_after_discount' ,
        'quantity' , 'description',];
    protected $casts = [
        'images' => 'json',
    ];
    //every product has a shop that is belong to
    public function shopper(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Shopper::class);
    }

    //every product have many tags for searching
    public function tags(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

}
