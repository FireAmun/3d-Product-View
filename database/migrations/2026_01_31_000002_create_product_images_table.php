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
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Image ordering for 360° rotation sequence
            $table->unsignedInteger('order')->default(0);

            // Original upload info
            $table->string('original_filename');
            $table->string('original_path');
            $table->unsignedBigInteger('original_size'); // bytes

            // Optimized/processed image
            $table->string('optimized_path')->nullable();
            $table->unsignedBigInteger('optimized_size')->nullable();

            // Image dimensions
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();

            // Processing status
            $table->enum('status', ['pending', 'processing', 'ready', 'failed'])->default('pending');

            $table->timestamps();

            // Index for ordered retrieval
            $table->index(['product_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
