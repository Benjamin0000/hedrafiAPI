<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = [
        'nft_id',
        'seller',
        'price',
        'active',
        'list_tx_hash',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function nft()
    {
        return $this->belongsTo(Nft::class);
    }
}
