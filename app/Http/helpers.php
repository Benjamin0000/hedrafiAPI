<?php 

use Illuminate\Support\Facades\Http; 
use kornrunner\Keccak;


function test_meta_data($txId)
{
    [$acc, $time] = explode('@', $txId);
    [$sec, $nano] = explode('.', $time);
    $mirrorTx = "$acc-$sec-$nano";

    $response = Http::get("https://testnet.mirrornode.hedera.com/api/v1/transactions/$mirrorTx");
    \Log::info($mirrorTx); 
    $data = $response->json();

    $minted = [];

    foreach ($data['transactions'] as $tx) {
        if ($tx['name'] === 'TOKENMINT') {
            foreach ($tx['nft_transfers'] as $nft) {
                $minted[] = $nft;
            }
        }
    }

    $serial_number = 0; 

    foreach ($minted as $nft) {
        $serial_number = $nft['serial_number']; 
    }

    return $serial_number; 
}


function ipfsToHttp($url)
{
    if (!$url) return null;

    if (str_starts_with($url, 'ipfs://')) {
        return 'https://gateway.pinata.cloud/ipfs/' . str_replace('ipfs://', '', $url);
    }

    return $url;
}












/**
 * Loops through your existing $eventAbis and generates Topic0 hashes
 */
function generateSigs() {
    $sigs = [];

$eventAbis = [
    'CollectionCreated' => [
        ['name' => 'collectionAddress', 'type' => 'address', 'indexed' => true],
        ['name' => 'creator', 'type' => 'address', 'indexed' => true],
        ['name' => 'baseUrl', 'type' => 'string', 'indexed' => false],
    ],
    'NFTMinted' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'serialNumbers', 'type' => 'int64[]', 'indexed' => false],
        ['name' => 'to', 'type' => 'address', 'indexed' => true],
    ],
    'NFTListed' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'serialNumber', 'type' => 'int64', 'indexed' => false],
        ['name' => 'price', 'type' => 'uint256', 'indexed' => false],
        ['name' => 'seller', 'type' => 'address', 'indexed' => true],
    ],
    'NFTSold' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'serialNumber', 'type' => 'int64', 'indexed' => false],
        ['name' => 'amount', 'type' => 'uint256', 'indexed' => false],
        ['name' => 'buyer', 'type' => 'address', 'indexed' => false],
        ['name' => 'seller', 'type' => 'address', 'indexed' => false],
    ],
    'OfferPlaced' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'serialNumber', 'type' => 'int64', 'indexed' => false],
        ['name' => 'amount', 'type' => 'uint256', 'indexed' => false],
        ['name' => 'bidder', 'type' => 'address', 'indexed' => true],
    ],
    'OfferAccepted' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'serialNumber', 'type' => 'int64', 'indexed' => false],
        ['name' => 'amount', 'type' => 'uint256', 'indexed' => false],
        ['name' => 'bidder', 'type' => 'address', 'indexed' => false],
        ['name' => 'seller', 'type' => 'address', 'indexed' => false],
    ],
    'ListingCancelled' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'serialNumber', 'type' => 'int64', 'indexed' => false],
        ['name' => 'owner', 'type' => 'address', 'indexed' => true],
    ],
    'FeeUpdated' => [
        ['name' => 'token', 'type' => 'address', 'indexed' => true],
        ['name' => 'royalty', 'type' => 'int64', 'indexed' => false],
        ['name' => 'fallbackAmount', 'type' => 'int64', 'indexed' => false],
    ],
];
    foreach ($eventAbis as $eventName => $inputs) {
        // 1. Extract just the types: ['address', 'int64[]', 'address']
        $types = array_map(fn($input) => $input['type'], $inputs);
        
        // 2. Format as "EventName(type1,type2)"
        $signature = $eventName . '(' . implode(',', $types) . ')';
        
        // 3. Hash it using Keccak-256
        $topic0 = '0x' . Keccak::hash($signature, 256);
        
        // 4. Store in the SIGS format you wanted
        $sigs[$topic0] = $eventName;
    }

    return $sigs; 
} 


