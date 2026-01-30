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
        Schema::create('view_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Viewer context
            $table->enum('view_type', ['direct', 'embed'])->default('direct');
            $table->string('embed_domain')->nullable(); // Domain where embed is shown

            // Visitor info (anonymized)
            $table->string('ip_hash', 64)->nullable(); // Hashed IP for unique visitors
            $table->string('user_agent')->nullable();
            $table->string('country', 2)->nullable(); // ISO country code

            // Session info
            $table->string('session_id', 64)->nullable();
            $table->unsignedInteger('interaction_count')->default(0); // Number of rotations/interactions
            $table->unsignedInteger('duration_seconds')->nullable(); // Time spent viewing

            // Referrer
            $table->string('referrer')->nullable();

            $table->timestamp('viewed_at');

            // Indexes for analytics queries
            $table->index(['product_id', 'viewed_at']);
            $table->index(['product_id', 'view_type']);
            $table->index('viewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('view_analytics');
    }
};
