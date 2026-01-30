<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViewAnalytic extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'view_type',
        'embed_domain',
        'ip_hash',
        'user_agent',
        'country',
        'session_id',
        'interaction_count',
        'duration_seconds',
        'referrer',
        'viewed_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'interaction_count' => 'integer',
        'duration_seconds' => 'integer',
        'viewed_at' => 'datetime',
    ];

    /**
     * The table associated with the model.
     */
    protected $table = 'view_analytics';

    /**
     * View type constants
     */
    public const TYPE_DIRECT = 'direct';
    public const TYPE_EMBED = 'embed';

    /**
     * Get the product that was viewed.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Create a hashed IP address for privacy.
     */
    public static function hashIp(string $ip): string
    {
        return hash('sha256', $ip . config('app.key'));
    }

    /**
     * Extract domain from URL.
     */
    public static function extractDomain(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $parsed = parse_url($url);
        return $parsed['host'] ?? null;
    }

    /**
     * Record a view for a product.
     */
    public static function recordView(
        Product $product,
        string $viewType = self::TYPE_DIRECT,
        ?string $embedDomain = null,
        ?string $ip = null,
        ?string $userAgent = null,
        ?string $referrer = null
    ): self {
        return self::create([
            'product_id' => $product->id,
            'view_type' => $viewType,
            'embed_domain' => $embedDomain,
            'ip_hash' => $ip ? self::hashIp($ip) : null,
            'user_agent' => $userAgent ? substr($userAgent, 0, 255) : null,
            'referrer' => $referrer ? substr($referrer, 0, 255) : null,
            'viewed_at' => now(),
        ]);
    }
}
