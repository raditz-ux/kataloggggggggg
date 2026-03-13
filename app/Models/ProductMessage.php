<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMessage extends Model
{
    protected $fillable = [
'product_id',
'sender',
'message'
];
}
