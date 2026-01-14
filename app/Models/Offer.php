<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'nft_id',
        'bidder',
        'amount',
        'active',
        'offer_tx_hash',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function nft()
    {
        return $this->belongsTo(Nft::class);
    }
}
