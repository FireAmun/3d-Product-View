<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('dashboard') }}" class="text-zinc-400 hover:text-white mr-3 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Upload Images') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Progress Steps --}}
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-zinc-300">Create Product</span>
                    </div>
                    <div class="flex-1 h-px bg-zinc-700 mx-4"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-zinc-900">2</span>
                        </div>
                        <span class="ml-3 text-sm font-medium text-white">Upload Images</span>
                    </div>
                    <div class="flex-1 h-px bg-zinc-700 mx-4"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-zinc-700 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-zinc-400">3</span>
                        </div>
                        <span class="ml-3 text-sm font-medium text-zinc-500">Generate Viewer</span>
                    </div>
                </div>
            </div>

            {{-- Product Info Card --}}
            <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-white">{{ $product->name }}</h3>
                        @if($product->description)
                            <p class="text-sm text-zinc-400 mt-1">{{ $product->description }}</p>
                        @endif
                    </div>
                    <div class="flex items-center text-sm text-zinc-400">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $product->images->count() }} / {{ config('viewer.image.max_count', 72) }} images
                    </div>
                </div>
            </div>

            {{-- Upload Area --}}
            <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-6" x-data="imageUploader()">

                {{-- Dropzone --}}
                <div class="relative"
                     @dragover.prevent="isDragging = true"
                     @dragleave.prevent="isDragging = false"
                     @drop.prevent="handleDrop($event)">

                    <div :class="isDragging ? 'border-white bg-zinc-700/50' : 'border-zinc-600'"
                         class="border-2 border-dashed rounded-xl p-10 text-center transition-all duration-200 cursor-pointer hover:border-zinc-500 hover:bg-zinc-800/80"
                         @click="$refs.fileInput.click()">

                        <input type="file"
                               x-ref="fileInput"
                               @change="handleFiles($event)"
                               multiple
                               accept="image/jpeg,image/png,image/webp"
                               class="hidden">

                        <div class="w-16 h-16 bg-zinc-700/50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>

                        <p class="text-base font-medium text-zinc-300">
                            <span class="text-white">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-sm text-zinc-500 mt-2">
                            JPG, PNG or WebP • Max {{ config('viewer.image.max_size', 10240) / 1024 }}MB each
                        </p>
                        <p class="text-xs text-zinc-600 mt-1">
                            Upload {{ config('viewer.image.min_count', 8) }}-{{ config('viewer.image.max_count', 72) }} images for 360° rotation
                        </p>
                    </div>
                </div>

                {{-- Upload Progress --}}
                <div x-show="isUploading" x-cloak class="mt-6">
                    <div class="bg-zinc-900/50 rounded-xl border border-zinc-700/50 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-blue-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-white">Uploading images...</span>
                                    <p class="text-xs text-zinc-500"><span x-text="uploadedCount"></span> of <span x-text="totalCount"></span> files</p>
                                </div>
                            </div>
                            <span class="text-sm font-mono text-zinc-400" x-text="uploadProgress + '%'"></span>
                        </div>
                        <div class="w-full bg-zinc-700 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-400 h-1.5 rounded-full transition-all duration-300"
                                 :style="'width: ' + uploadProgress + '%'"></div>
                        </div>
                    </div>
                </div>

                {{-- Uploaded Images Grid --}}
                <div x-show="images.length > 0" x-cloak class="mt-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-medium text-white flex items-center">
                            <svg class="w-4 h-4 mr-2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Uploaded Images (<span x-text="images.length"></span>)
                        </h4>
                        <p class="text-xs text-zinc-500 flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                            </svg>
                            Drag to reorder
                        </p>
                    </div>

                    <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2" x-ref="imageGrid">
                        <template x-for="(image, index) in images" :key="image.id">
                            <div class="relative aspect-square bg-zinc-800 rounded-lg overflow-hidden group cursor-move border border-zinc-700/50 hover:border-zinc-600 transition-colors"
                                 draggable="true"
                                 @dragstart="dragStart($event, index)"
                                 @dragover.prevent="dragOver($event, index)"
                                 @drop.prevent="drop($event, index)"
                                 :class="dragOverIndex === index ? 'ring-2 ring-white ring-offset-2 ring-offset-zinc-900' : ''">

                                <img :src="image.preview || image.url"
                                     :alt="image.filename"
                                     class="w-full h-full object-cover">

                                {{-- Order Badge --}}
                                <div class="absolute top-1 left-1 w-5 h-5 bg-black/70 backdrop-blur-sm rounded text-white text-xs flex items-center justify-center font-medium"
                                     x-text="index + 1"></div>

                                {{-- Delete Button --}}
                                <button @click.stop="removeImage(image.id, index)"
                                        class="absolute top-1 right-1 w-5 h-5 bg-red-500/80 backdrop-blur-sm rounded text-white opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center hover:bg-red-500">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>

                                {{-- Drag Indicator --}}
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                                    <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                                    </svg>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Requirements Info --}}
                <div class="mt-6 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm">
                            <p class="font-medium text-blue-300">Tips for best results</p>
                            <ul class="mt-2 space-y-1 text-blue-400/80">
                                <li class="flex items-center">
                                    <span class="w-1 h-1 bg-blue-400/60 rounded-full mr-2"></span>
                                    Take photos at equal intervals around the product (e.g., every 10°)
                                </li>
                                <li class="flex items-center">
                                    <span class="w-1 h-1 bg-blue-400/60 rounded-full mr-2"></span>
                                    Keep camera at the same height and distance for all shots
                                </li>
                                <li class="flex items-center">
                                    <span class="w-1 h-1 bg-blue-400/60 rounded-full mr-2"></span>
                                    Use consistent lighting to avoid flicker
                                </li>
                                <li class="flex items-center">
                                    <span class="w-1 h-1 bg-blue-400/60 rounded-full mr-2"></span>
                                    Name files in order (001.jpg, 002.jpg...) for auto-sorting
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Image Count Indicator --}}
                <div x-show="images.length > 0" x-cloak class="mt-6">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-zinc-400">Image count</span>
                        <span :class="images.length >= {{ config('viewer.image.min_count', 8) }} ? 'text-green-400' : 'text-yellow-400'">
                            <span x-text="images.length"></span> / {{ config('viewer.image.min_count', 8) }} minimum
                        </span>
                    </div>
                    <div class="mt-2 w-full bg-zinc-700 rounded-full h-1.5 overflow-hidden">
                        <div :class="images.length >= {{ config('viewer.image.min_count', 8) }} ? 'bg-green-500' : 'bg-yellow-500'"
                             class="h-1.5 rounded-full transition-all duration-300"
                             :style="'width: ' + Math.min(100, (images.length / {{ config('viewer.image.min_count', 8) }}) * 100) + '%'"></div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between mt-8 pt-6 border-t border-zinc-700/50">
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white transition-colors">
                        Save for Later
                    </a>

                    <form method="POST" action="{{ route('products.process', $product) }}" x-ref="processForm">
                        @csrf
                        <button type="submit"
                                :disabled="images.length < {{ config('viewer.image.min_count', 8) }} || isProcessing"
                                @click="isProcessing = true"
                                :class="images.length < {{ config('viewer.image.min_count', 8) }} ? 'bg-zinc-700 text-zinc-500 cursor-not-allowed' : 'bg-white text-zinc-900 hover:bg-zinc-100'"
                                class="px-5 py-2.5 text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-white transition-all flex items-center">
                            <template x-if="isProcessing">
                                <svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-show="images.length < {{ config('viewer.image.min_count', 8) }}">
                                Need <span x-text="{{ config('viewer.image.min_count', 8) }} - images.length"></span> more images
                            </span>
                            <span x-show="images.length >= {{ config('viewer.image.min_count', 8) }} && !isProcessing">
                                Generate 360° Viewer
                            </span>
                            <span x-show="isProcessing">
                                Starting...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function imageUploader() {
            return {
                images: @json($product->images->map(fn($img) => ['id' => $img->id, 'filename' => $img->original_filename, 'url' => $img->viewer_url])),
                isDragging: false,
                isUploading: false,
                isProcessing: false,
                uploadProgress: 0,
                uploadedCount: 0,
                totalCount: 0,
                draggedIndex: null,
                dragOverIndex: null,

                handleFiles(event) {
                    const files = event.target.files;
                    if (files.length) {
                        this.uploadFiles(files);
                    }
                },

                handleDrop(event) {
                    this.isDragging = false;
                    const files = event.dataTransfer.files;
                    if (files.length) {
                        this.uploadFiles(files);
                    }
                },

                async uploadFiles(files) {
                    this.totalCount = files.length;
                    this.uploadedCount = 0;
                    this.isUploading = true;
                    this.uploadProgress = 0;

                    const formData = new FormData();
                    for (let i = 0; i < files.length; i++) {
                        formData.append('images[]', files[i]);
                    }

                    try {
                        const xhr = new XMLHttpRequest();

                        xhr.upload.addEventListener('progress', (e) => {
                            if (e.lengthComputable) {
                                this.uploadProgress = Math.round((e.loaded / e.total) * 100);
                                this.uploadedCount = Math.floor((e.loaded / e.total) * this.totalCount);
                            }
                        });

                        xhr.addEventListener('load', () => {
                            if (xhr.status === 200) {
                                const data = JSON.parse(xhr.responseText);
                                if (data.success) {
                                    window.showToast(`${data.images.length} images uploaded successfully`, 'success');
                                    setTimeout(() => location.reload(), 500);
                                } else {
                                    window.showToast(data.message || 'Upload failed', 'error');
                                }
                            } else {
                                window.showToast('Upload failed. Please try again.', 'error');
                            }
                            this.isUploading = false;
                        });

                        xhr.addEventListener('error', () => {
                            window.showToast('Upload failed. Please check your connection.', 'error');
                            this.isUploading = false;
                        });

                        xhr.open('POST', '{{ route("products.upload.images", $product) }}');
                        xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                        xhr.setRequestHeader('Accept', 'application/json');
                        xhr.send(formData);
                    } catch (error) {
                        console.error('Upload error:', error);
                        window.showToast('Upload failed. Please try again.', 'error');
                        this.isUploading = false;
                    }
                },

                async removeImage(imageId, index) {
                    if (!confirm('Remove this image?')) return;

                    try {
                        const response = await fetch(`/products/{{ $product->id }}/images/${imageId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                        });

                        if (response.ok) {
                            this.images.splice(index, 1);
                            window.showToast('Image removed', 'info');
                        }
                    } catch (error) {
                        console.error('Delete error:', error);
                        window.showToast('Failed to remove image', 'error');
                    }
                },

                dragStart(event, index) {
                    this.draggedIndex = index;
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', index);
                },

                dragOver(event, index) {
                    this.dragOverIndex = index;
                },

                drop(event, targetIndex) {
                    this.dragOverIndex = null;
                    if (this.draggedIndex === null || this.draggedIndex === targetIndex) return;

                    const draggedItem = this.images[this.draggedIndex];
                    this.images.splice(this.draggedIndex, 1);
                    this.images.splice(targetIndex, 0, draggedItem);
                    this.draggedIndex = null;

                    this.saveOrder();
                },

                async saveOrder() {
                    const order = this.images.map(img => img.id);

                    try {
                        await fetch('{{ route("products.reorder", $product) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ order }),
                        });
                        window.showToast('Order updated', 'success', 2000);
                    } catch (error) {
                        console.error('Reorder error:', error);
                        window.showToast('Failed to save order', 'error');
                    }
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
