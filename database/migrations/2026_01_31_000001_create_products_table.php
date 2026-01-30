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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Product info
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Status: pending -> processing -> ready / failed
            $table->enum('status', ['pending', 'processing', 'ready', 'failed'])->default('pending');
            $table->text('error_message')->nullable();

            // Public access
            $table->string('public_token', 32)->unique();
            $table->boolean('is_public')->default(true);

            // Viewer configuration (JSON)
            $table->json('viewer_config')->nullable();

            // Analytics
            $table->unsignedBigInteger('view_count')->default(0);

            // Processing timestamps
            $table->timestamp('processing_started_at')->nullable();
            $table->timestamp('processing_completed_at')->nullable();

            $table->timestamps();

            // Indexes for dashboard queries
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
