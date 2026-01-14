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
        Schema::create('nfts', function (Blueprint $table) {
            $table->id();
            $table->string('token_address');
            $table->bigInteger('serial_number')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_url');
            $table->string('metadata_url');
            $table->string('owner');
            $table->string('creator');
            $table->integer('royalty_bp')->default(0);
            $table->json('attributes');
            $table->enum('status', ['none','minted','listed','sold'])->default('none');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nfts');
    }
};
