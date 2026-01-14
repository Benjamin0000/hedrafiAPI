<?php 

use Illuminate\Support\Facades\Http; 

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