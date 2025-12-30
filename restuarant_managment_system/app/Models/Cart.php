<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperCart
 */
class Cart extends Model
{
    protected $fillable = [
        'title',
        'details',
        'price',
        'image',
        'quantity',
    ];
}
