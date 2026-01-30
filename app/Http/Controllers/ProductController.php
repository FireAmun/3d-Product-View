<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessProductImages;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    use AuthorizesRequests;

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = $request->user()->products()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => Product::STATUS_PENDING,
            'viewer_config' => Product::getDefaultViewerConfig(),
        ]);

        return redirect()->route('products.upload', $product)
            ->with('success', 'Product created. Now upload your images.');
    }

    /**
     * Show the image upload page.
     */
    public function upload(Product $product): View
    {
        $this->authorize('update', $product);

        return view('products.upload', compact('product'));
    }

    /**
     * Handle image upload via AJAX.
     */
    public function uploadImages(Request $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:' . config('viewer.image.max_size', 10240),
            ],
        ]);

        $uploadedImages = [];
        $disk = Storage::disk(config('viewer.storage.disk', 'products'));
        $basePath = $product->id;

        foreach ($request->file('images') as $index => $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $basePath . '/originals/' . $filename;

            // Store original
            $disk->putFileAs(
                $basePath . '/originals',
                $file,
                $filename
            );

            // Create image record
            $image = $product->images()->create([
                'order' => $product->images()->count() + $index,
                'original_filename' => $file->getClientOriginalName(),
                'original_path' => $path,
                'original_size' => $file->getSize(),
                'status' => ProductImage::STATUS_PENDING,
            ]);

            $uploadedImages[] = [
                'id' => $image->id,
                'filename' => $image->original_filename,
                'order' => $image->order,
            ];
        }

        return response()->json([
            'success' => true,
            'images' => $uploadedImages,
            'total' => $product->images()->count(),
        ]);
    }

    /**
     * Start processing the product images.
     */
    public function process(Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $imageCount = $product->images()->count();
        $minImages = config('viewer.image.min_count', 8);

        if ($imageCount < $minImages) {
            return back()->with('error', "Please upload at least {$minImages} images for a smooth 360° view.");
        }

        // Update status and dispatch job
        $product->update([
            'status' => Product::STATUS_PROCESSING,
            'processing_started_at' => now(),
        ]);

        ProcessProductImages::dispatch($product);

        return redirect()->route('products.show', $product)
            ->with('success', 'Processing started. This may take a few minutes.');
    }

    /**
     * Display the product details.
     */
    public function show(Product $product): View
    {
        $this->authorize('view', $product);

        $product->load(['images' => function ($query) {
            $query->orderBy('order');
        }]);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the product.
     */
    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('products.edit', compact('product'));
    }

    /**
     * Update the product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['boolean'],
        ]);

        $product->update($validated);

        return redirect()->route('products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        // Delete images from storage
        $disk = Storage::disk(config('viewer.storage.disk', 'products'));
        $disk->deleteDirectory($product->id);

        $product->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Reorder images via AJAX.
     */
    public function reorderImages(Request $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer', 'exists:product_images,id'],
        ]);

        foreach ($validated['order'] as $position => $imageId) {
            ProductImage::where('id', $imageId)
                ->where('product_id', $product->id)
                ->update(['order' => $position]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Delete a single image.
     */
    public function deleteImage(Product $product, ProductImage $image): JsonResponse
    {
        $this->authorize('update', $product);

        if ($image->product_id !== $product->id) {
            abort(403);
        }

        $disk = Storage::disk(config('viewer.storage.disk', 'products'));

        if ($image->original_path) {
            $disk->delete($image->original_path);
        }
        if ($image->optimized_path) {
            $disk->delete($image->optimized_path);
        }

        $image->delete();

        return response()->json([
            'success' => true,
            'total' => $product->images()->count(),
        ]);
    }
}
