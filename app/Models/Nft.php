<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nft extends Model
{
    protected $fillable = [
        'token_address',
        'serial_number',
        'owner',
        'creator',
        'name',
        'description',
        'image_url',
        'metadata_url',
        'attributes',
        'royalty_bp',
        // 'mint_tx_hash',
        // 'is_listed',
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function listings()
    {
        return $this->hasOne(Listing::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
}
