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
    ];

    protected $appends = ['price'];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function getPriceAttribute()
    {
        $listing = Listing::where('nft_id', $this->id)->where('active', 1)->first();
        return $listing ? $listing->price : null;
    }

    public function listings()
    {
        return $this->hasOne(Listing::class);
    }

    public function current_listing()
    {
        return Listing::where('nft_id', $this->id)->where('active', 1)->first();
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
}
