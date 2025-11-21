<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    protected $fillable = ['title', 'product_id', 'image', 'slug', 'price', 'qty'];
}
