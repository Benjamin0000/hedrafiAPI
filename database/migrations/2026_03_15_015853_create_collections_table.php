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
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('address')->unique(); // Hedera Token ID/Address
            $table->string('creator_address')->index();
            $table->string('name');
            $table->string('symbol');
            $table->text('base_uri')->nullable();
            $table->bigInteger('max_supply')->default(-1);
            $table->bigInteger('minted_count')->default(0);
            $table->unsignedBigInteger('mint_price')->default(0); // in tinybars
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
