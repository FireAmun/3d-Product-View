<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProcessProductImages implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying.
     */
    public array $backoff = [30, 60, 120];

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Product $product
    ) {
        $this->onQueue(config('viewer.queue.name', 'default'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Processing product images", ['product_id' => $this->product->id]);

        try {
            $disk = Storage::disk(config('viewer.storage.disk', 'products'));
            $images = $this->product->images()->orderBy('order')->get();

            if ($images->isEmpty()) {
                throw new \Exception('No images to process');
            }

            // Sort images by filename for consistent ordering
            $this->orderImagesByFilename($images);

            // Process each image
            foreach ($images as $image) {
                $this->processImage($image, $disk);
            }

            // Generate viewer configuration
            $this->generateViewerConfig();

            // Mark as ready
            $this->product->update([
                'status' => Product::STATUS_READY,
                'processing_completed_at' => now(),
                'error_message' => null,
            ]);

            Log::info("Product processing completed", ['product_id' => $this->product->id]);

        } catch (\Exception $e) {
            Log::error("Product processing failed", [
                'product_id' => $this->product->id,
                'error' => $e->getMessage(),
            ]);

            $this->product->update([
                'status' => Product::STATUS_FAILED,
                'error_message' => $e->getMessage(),
                'processing_completed_at' => now(),
            ]);

            throw $e;
        }
    }

    /**
     * Order images by filename (natural sorting).
     */
    protected function orderImagesByFilename($images): void
    {
        // Extract and sort by natural filename order
        $sorted = $images->sortBy(function ($image) {
            // Extract number from filename for natural sorting
            preg_match('/(\d+)/', $image->original_filename, $matches);
            return isset($matches[1]) ? (int) $matches[1] : $image->original_filename;
        })->values();

        // Update order in database
        foreach ($sorted as $index => $image) {
            $image->update(['order' => $index]);
        }
    }

    /**
     * Process a single image.
     */
    protected function processImage(ProductImage $image, $disk): void
    {
        $image->update(['status' => ProductImage::STATUS_PROCESSING]);

        try {
            // Read original image
            $originalPath = $image->original_path;
            $contents = $disk->get($originalPath);

            if (!$contents) {
                throw new \Exception("Cannot read image: {$originalPath}");
            }

            // Initialize Intervention Image
            $manager = new ImageManager(new Driver());
            $img = $manager->read($contents);

            // Get original dimensions
            $originalWidth = $img->width();
            $originalHeight = $img->height();

            // Resize if too large
            $maxWidth = config('viewer.optimization.max_width', 1920);
            $maxHeight = config('viewer.optimization.max_height', 1920);

            if ($originalWidth > $maxWidth || $originalHeight > $maxHeight) {
                $img->scaleDown(width: $maxWidth, height: $maxHeight);
            }

            // Determine output format
            $quality = (int) config('viewer.optimization.quality', 85);
            $convertToWebp = config('viewer.optimization.convert_to_webp', true);

            if ($convertToWebp) {
                $encoded = $img->toWebp($quality);
                $extension = 'webp';
            } else {
                $encoded = $img->toJpeg($quality);
                $extension = 'jpg';
            }

            // Generate optimized path
            $optimizedFilename = pathinfo($image->original_filename, PATHINFO_FILENAME) . '.' . $extension;
            $optimizedPath = $this->product->id . '/optimized/' . $optimizedFilename;

            // Store optimized image
            $disk->put($optimizedPath, (string) $encoded);

            // Update image record
            $image->update([
                'optimized_path' => $optimizedPath,
                'optimized_size' => strlen((string) $encoded),
                'width' => $img->width(),
                'height' => $img->height(),
                'status' => ProductImage::STATUS_READY,
            ]);

        } catch (\Exception $e) {
            $image->update(['status' => ProductImage::STATUS_FAILED]);
            throw $e;
        }
    }

    /**
     * Generate viewer configuration based on processed images.
     */
    protected function generateViewerConfig(): void
    {
        $images = $this->product->images()
            ->where('status', ProductImage::STATUS_READY)
            ->orderBy('order')
            ->get();

        if ($images->isEmpty()) {
            throw new \Exception('No images were successfully processed');
        }

        $firstImage = $images->first();

        $config = array_merge(Product::getDefaultViewerConfig(), [
            'totalFrames' => $images->count(),
            'imageWidth' => $firstImage->width,
            'imageHeight' => $firstImage->height,
            'startFrame' => 0,
            'sensitivity' => 10, // pixels to move per frame
        ]);

        $this->product->update(['viewer_config' => $config]);
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("ProcessProductImages job failed permanently", [
            'product_id' => $this->product->id,
            'error' => $exception->getMessage(),
        ]);

        $this->product->update([
            'status' => Product::STATUS_FAILED,
            'error_message' => 'Processing failed after multiple attempts. Please try again or contact support.',
            'processing_completed_at' => now(),
        ]);
    }
}
