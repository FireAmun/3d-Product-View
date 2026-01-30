<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the user's dashboard with products overview.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Get user's products with image count
        $products = $user->products()
            ->withCount('images')
            ->orderByDesc('created_at')
            ->paginate(12);

        // Dashboard stats
        $stats = [
            'total_products' => $user->products()->count(),
            'ready_products' => $user->products()->where('status', Product::STATUS_READY)->count(),
            'processing_products' => $user->products()->where('status', Product::STATUS_PROCESSING)->count(),
            'total_views' => $user->products()->sum('view_count'),
        ];

        return view('dashboard', compact('products', 'stats'));
    }
}
