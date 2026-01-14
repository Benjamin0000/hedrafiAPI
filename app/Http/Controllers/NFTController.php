<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Nft;
use App\Models\Listing;



class NFTController extends Controller
{
    
    public function mint(Request $request)
    {

        $attributes = $request->input('attributes', []);

        if (is_string($attributes)) {
            $attributes = json_decode($attributes, true);
        }

        // Upload image
        $image = $request->file('image');

        $imageResponse = Http::withToken(env('PINATA_JWT'))
            ->attach(
                'file',
                file_get_contents($image->getRealPath()),
                $image->getClientOriginalName()
            )
            ->post('https://api.pinata.cloud/pinning/pinFileToIPFS');

        $imageHash = $imageResponse->json()['IpfsHash'];
        $imageUrl = "ipfs://$imageHash";

        // Metadata JSON
        $metadata = [
            "name" => $request->input('name'),
            "description" => $request->input('description'),
            "image" => $imageUrl,
            "external_url" => $request->input('external_link'),
            "royalty" => $request->input('royalty') . '%',
            "attributes" => collect($attributes)->map(function ($attr) {
                return [
                    "trait_type" => $attr['trait_type'],
                    "value" => $attr['value']
                ];
            })->values()->toArray()
        ];

        $metaResponse = Http::withToken(env('PINATA_JWT'))
            ->post('https://api.pinata.cloud/pinning/pinJSONToIPFS', $metadata);

        $metaHash = $metaResponse->json()['IpfsHash'];
        $metadataUrl = "ipfs://$metaHash";

        // Save DB
        $nft = Nft::create([
            'name' => $request->name,
            'description' => $request->description,
            'image_url' => $imageUrl,
            'metadata_url' => $metadataUrl,
            'owner' => $request->owner,
            'creator' => $request->owner,
            'attributes' => $attributes,
            'token_address' => env('NFT_TOKEN'),
            'royalty_bp' => $request->royalty ?? 0,
        ]);

        return response()->json([
            'metadata_url' => $metadataUrl,
            'nft' => $nft
        ]);
    }

    public function finalizeMint(Request $request)
    {
        $txId = $request->tx_id;
        $metadataUrl = $request->metadata_url;

        $no = test_meta_data($txId);

        if($no > 0){
            $nft = Nft::where('metadata_url', $metadataUrl)->first(); 
            if($nft){
                $nft->serial_number = $no;
                $nft->status = "minted";
                $nft->save();

                return response()->json([
                    'success' => true
                ]);
            }
        }
        return response()->json([
            'error' => true 
        ]); 

    }

    public function finalizeBuy(Request $request)
    {
        $id = $request->id;
        $buyer = $request->buyer;

        $nft = Nft::find($id);
        if($nft){
            $listing = $nft->current_listing(); 
            $listing->active = 0; 
            $listing->save(); 

            $nft->status = "sold";
            $nft->owner = $buyer;
            $nft->save();

            return response()->json([
                'success' => true
            ]);
        }
       
        return response()->json([
            'error' => true 
        ]); 

    }


    public function myNFTs($account)
    {
        $nfts = Nft::where('owner', $account)->whereNotNull('serial_number')->get()->toArray();
        return response()->json($nfts); 
    }

    public function listNFT(Request $request)
    {
        $id = $request->token_id;
        $Listing = Listing::create([
            'nft_id' => $id,
            'seller' => $request->seller,
            'price' => $request->price,
        ]);

        $nft = Nft::find($id);
        if($nft){
            $nft->status = "listed"; 
            $nft->save(); 
        }

        return $Listing; 
    }

    public function listings()
    {
        $nfts = Nft::where('status', 'listed')->get()->toArray();
        return response()->json($nfts);
    }

    public function nft($id)
    {
        $nft = Nft::with('listings')->findOrFail($id);

        $attributes = [];

        if ($nft->metadata_url) {
            try {
                $metadataUrl = ipfsToHttp($nft->metadata_url);

                $response = Http::timeout(10)->get($metadataUrl);

                if ($response->successful()) {
                    $metadata = $response->json();
                    $attributes = $metadata['attributes'] ?? [];
                }
            } catch (\Exception $e) {
                // fail silently – never break NFT page because of IPFS outage
            }
        }

        return response()->json([
            ...$nft->toArray(),
            'attributes' => $attributes,
            'price' => optional($nft->listings)->price,
            'is_listed' => optional($nft->listings)->active ?? false,
        ]);
    }
}
