<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'token_address',
        'serial_number',
        'amount',
        'buyer_address',
        'seller_address',
    ];
}
