<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ViewAnalytic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ViewerController extends Controller
{
    /**
     * Display the public viewer page.
     */
    public function show(Request $request, string $token): View
    {
        $product = Product::where('public_token', $token)
            ->where('status', Product::STATUS_READY)
            ->where('is_public', true)
            ->firstOrFail();

        // Load ordered images
        $product->load(['images' => function ($query) {
            $query->where('status', 'ready')->orderBy('order');
        }]);

        // Track view
        $this->trackView($request, $product, ViewAnalytic::TYPE_DIRECT);

        // Increment view count
        $product->incrementViews();

        return view('viewer.show', compact('product'));
    }

    /**
     * Display the embeddable viewer page.
     */
    public function embed(Request $request, string $token): View
    {
        $product = Product::where('public_token', $token)
            ->where('status', Product::STATUS_READY)
            ->where('is_public', true)
            ->firstOrFail();

        // Load ordered images
        $product->load(['images' => function ($query) {
            $query->where('status', 'ready')->orderBy('order');
        }]);

        // Track embed view
        $embedDomain = $request->header('Referer')
            ? ViewAnalytic::extractDomain($request->header('Referer'))
            : null;

        $this->trackView($request, $product, ViewAnalytic::TYPE_EMBED, $embedDomain);

        // Increment view count
        $product->incrementViews();

        // Use minimal layout for embed
        return view('viewer.embed', compact('product'));
    }

    /**
     * Get product images as JSON (for AJAX loading).
     */
    public function images(string $token)
    {
        $product = Product::where('public_token', $token)
            ->where('status', Product::STATUS_READY)
            ->where('is_public', true)
            ->firstOrFail();

        $images = $product->images()
            ->where('status', 'ready')
            ->orderBy('order')
            ->get()
            ->map(function ($image) {
                return [
                    'id' => $image->id,
                    'url' => $image->viewer_url,
                    'order' => $image->order,
                ];
            });

        return response()->json([
            'product' => [
                'name' => $product->name,
                'config' => $product->viewer_config,
            ],
            'images' => $images,
        ]);
    }

    /**
     * Track a view for analytics.
     */
    protected function trackView(
        Request $request,
        Product $product,
        string $viewType,
        ?string $embedDomain = null
    ): void {
        // Rate limit: only track unique views per session
        $sessionKey = 'viewed_product_' . $product->id;

        if ($request->session()->has($sessionKey)) {
            return;
        }

        ViewAnalytic::recordView(
            $product,
            $viewType,
            $embedDomain,
            $request->ip(),
            $request->userAgent(),
            $request->header('Referer')
        );

        $request->session()->put($sessionKey, true);
    }
}
