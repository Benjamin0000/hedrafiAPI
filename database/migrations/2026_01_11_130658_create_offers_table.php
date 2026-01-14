<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nft_id')->constrained()->cascadeOnDelete();
            $table->string('bidder');
            $table->decimal('amount', 65, 8);
            $table->boolean('active')->default(true);
            $table->string('offer_tx_hash')->nullable();
            $table->timestamps();

            $table->index(['nft_id','active']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
