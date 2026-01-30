<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'order',
        'original_filename',
        'original_path',
        'original_size',
        'optimized_path',
        'optimized_size',
        'width',
        'height',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'order' => 'integer',
        'original_size' => 'integer',
        'optimized_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    /**
     * Status constants
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY = 'ready';
    public const STATUS_FAILED = 'failed';

    /**
     * Get the product that owns the image.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the URL for the optimized image (for viewer).
     */
    public function getOptimizedUrlAttribute(): ?string
    {
        if (!$this->optimized_path) {
            return null;
        }

        return $this->buildR2Url($this->optimized_path);
    }

    /**
     * Get the URL for the original image.
     */
    public function getOriginalUrlAttribute(): ?string
    {
        if (!$this->original_path) {
            return null;
        }

        return $this->buildR2Url($this->original_path);
    }

    /**
     * Get the best available URL (optimized or original).
     */
    public function getViewerUrlAttribute(): string
    {
        return $this->optimized_url ?? $this->original_url ?? '';
    }

    /**
     * Check if image is ready for viewing.
     */
    public function isReady(): bool
    {
        return $this->status === self::STATUS_READY;
    }

    /**
     * Get file extension from original filename.
     */
    public function getExtensionAttribute(): string
    {
        return pathinfo($this->original_filename, PATHINFO_EXTENSION);
    }

    /**
     * Get human-readable file size.
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->optimized_size ?? $this->original_size;

        if ($bytes < 1024) {
            return $bytes . ' B';
        } elseif ($bytes < 1048576) {
            return round($bytes / 1024, 1) . ' KB';
        } else {
            return round($bytes / 1048576, 1) . ' MB';
        }
    }

    /**
     * Build the public URL for R2 storage.
     */
    protected function buildR2Url(string $path): string
    {
        $baseUrl = config('filesystems.disks.r2.url');

        if ($baseUrl) {
            return rtrim($baseUrl, '/') . '/' . $this->encodePathSegments($path);
        }

        // Fallback to products disk URL for local development
        $productsUrl = config('filesystems.disks.products.url');
        if ($productsUrl) {
            return rtrim($productsUrl, '/') . '/' . $this->encodePathSegments($path);
        }

        // Final fallback
        return url('storage/products/' . $this->encodePathSegments($path));
    }

    /**
     * Encode path segments while preserving directory separators.
     */
    protected function encodePathSegments(string $path): string
    {
        $segments = explode('/', ltrim($path, '/'));
        return implode('/', array_map('rawurlencode', $segments));
    }
}
