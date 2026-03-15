<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NFTController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/upload-metadata', [NFTController::class, 'mint']);
Route::post('/finalize-nft', [NFTController::class, 'finalizeMint']); //temporary route for testnet

Route::get('/my-nfts/{account}', [NFTController::class, 'myNFTs']);
Route::post('/list-nft', [NFTController::class, 'listNFT']);

Route::get('/listings', [NFTController::class, 'listings']);
Route::get('/nft/{id}', [NFTController::class, 'nft']);
Route::get('/nft-listing/{tokenId}/{serialNumber}', [NFTController::class, 'nftListing']);



Route::get('/finalize-buy', [NFTController::class, 'finalizeBuy']); 