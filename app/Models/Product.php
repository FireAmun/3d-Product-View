<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'status',
        'error_message',
        'public_token',
        'is_public',
        'viewer_config',
        'view_count',
        'processing_started_at',
        'processing_completed_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_public' => 'boolean',
        'viewer_config' => 'array',
        'view_count' => 'integer',
        'processing_started_at' => 'datetime',
        'processing_completed_at' => 'datetime',
    ];

    /**
     * Status constants for clarity
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY = 'ready';
    public const STATUS_FAILED = 'failed';

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Product $product) {
            // Auto-generate slug from name if not provided
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(6);
            }

            // Auto-generate public token
            if (empty($product->public_token)) {
                $product->public_token = Str::random(32);
            }
        });
    }

    /**
     * Get the user that owns the product.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the images for the product.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    /**
     * Get the view analytics for the product.
     */
    public function analytics(): HasMany
    {
        return $this->hasMany(ViewAnalytic::class);
    }

    /**
     * Get ready images ordered for the 360° viewer.
     */
    public function readyImages(): HasMany
    {
        return $this->images()->where('status', 'ready');
    }

    /**
     * Check if product is ready for viewing.
     */
    public function isReady(): bool
    {
        return $this->status === self::STATUS_READY;
    }

    /**
     * Check if product is currently processing.
     */
    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    /**
     * Check if product processing failed.
     */
    public function hasFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Get the public viewer URL.
     */
    public function getViewerUrlAttribute(): string
    {
        return route('viewer.show', $this->public_token);
    }

    /**
     * Get the embed code.
     */
    public function getEmbedCodeAttribute(): string
    {
        $url = route('viewer.embed', $this->public_token);
        return '<iframe src="' . $url . '" width="100%" height="500" frameborder="0" allowfullscreen></iframe>';
    }

    /**
     * Increment view count atomically.
     */
    public function incrementViews(): void
    {
        $this->increment('view_count');
    }

    /**
     * Get default viewer configuration.
     */
    public static function getDefaultViewerConfig(): array
    {
        return [
            'autoRotate' => false,
            'autoRotateSpeed' => 5,
            'enableZoom' => true,
            'maxZoom' => 2,
            'minZoom' => 1,
            'showControls' => true,
            'showFullscreen' => true,
            'backgroundColor' => '#ffffff',
            'loadingColor' => '#3b82f6',
        ];
    }
}
