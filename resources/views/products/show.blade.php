<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-zinc-400 hover:text-white mr-3 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    {{ $product->name }}
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('products.edit', $product) }}"
                   class="px-4 py-2 text-sm font-medium text-zinc-300 hover:text-white border border-zinc-600 rounded-lg hover:bg-zinc-800 transition-colors">
                    Edit
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="productShow()" x-init="init()">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Viewer Preview --}}
                <div class="lg:col-span-2">
                    <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 overflow-hidden">
                        @if($product->isReady())
                            {{-- 360° Viewer --}}
                            <div class="aspect-square bg-zinc-900 relative"
                                 id="viewer-container"
                                 data-images='@json($product->images->pluck("viewer_url"))'
                                 data-config='@json($product->viewer_config)'>
                                <div id="viewer-360" class="w-full h-full"></div>

                                {{-- Loading overlay --}}
                                <div id="viewer-loading" class="absolute inset-0 bg-zinc-900 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="w-12 h-12 border-3 border-zinc-700 border-t-white rounded-full animate-spin mx-auto mb-4"></div>
                                        <p class="text-sm text-zinc-400">Loading viewer...</p>
                                        <p id="loading-progress" class="text-xs text-zinc-500 mt-1">0%</p>
                                    </div>
                                </div>
                            </div>
                        @elseif($product->isProcessing())
                            {{-- Processing State with Auto-refresh --}}
                            <div class="aspect-square bg-zinc-900 flex items-center justify-center" x-show="status === 'processing'">
                                <div class="text-center max-w-sm px-6">
                                    <div class="relative w-20 h-20 mx-auto mb-6">
                                        <div class="absolute inset-0 border-4 border-zinc-700 rounded-full"></div>
                                        <div class="absolute inset-0 border-4 border-transparent border-t-blue-500 rounded-full animate-spin"></div>
                                        <div class="absolute inset-2 border-4 border-transparent border-t-blue-400 rounded-full animate-spin" style="animation-duration: 1.5s;"></div>
                                    </div>
                                    <h4 class="text-lg font-medium text-white mb-2">Processing Your Images</h4>
                                    <p class="text-sm text-zinc-400 mb-4">Optimizing and preparing your 360° viewer. This usually takes 1-2 minutes.</p>

                                    {{-- Progress indicators --}}
                                    <div class="space-y-3 text-left bg-zinc-800/50 rounded-lg p-4 mb-4">
                                        <div class="flex items-center text-sm">
                                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span class="text-zinc-300">Images uploaded</span>
                                        </div>
                                        <div class="flex items-center text-sm">
                                            <svg class="w-4 h-4 mr-2 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                            <span class="text-zinc-300">Optimizing images...</span>
                                        </div>
                                        <div class="flex items-center text-sm text-zinc-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>Generating viewer</span>
                                        </div>
                                    </div>

                                    <p class="text-xs text-zinc-500">
                                        <span x-text="'Checking status... (' + pollCount + ')'"></span>
                                    </p>
                                </div>
                            </div>
                        @elseif($product->hasFailed())
                            {{-- Failed State --}}
                            <div class="aspect-square bg-zinc-900 flex items-center justify-center p-8">
                                <div class="text-center max-w-sm">
                                    <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-medium text-white mb-2">Processing Failed</h4>
                                    <p class="text-sm text-red-400 mb-6">{{ $product->error_message ?? 'An error occurred while processing your images.' }}</p>
                                    <a href="{{ route('products.upload', $product) }}"
                                       class="inline-flex items-center px-5 py-2.5 bg-white text-zinc-900 text-sm font-medium rounded-lg hover:bg-zinc-100 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                        Try Again
                                    </a>
                                </div>
                            </div>
                        @else
                            {{-- Pending State --}}
                            <div class="aspect-square bg-zinc-900 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-medium text-white mb-2">No Images Yet</h4>
                                    <p class="text-sm text-zinc-400 mb-6">Upload images to create your 360° viewer</p>
                                    <a href="{{ route('products.upload', $product) }}"
                                       class="inline-flex items-center px-5 py-2.5 bg-white text-zinc-900 text-sm font-medium rounded-lg hover:bg-zinc-100 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        Upload Images
                                    </a>
                                </div>
                            </div>
                        @endif

                        {{-- Viewer Controls --}}
                        @if($product->isReady())
                            <div class="p-4 border-t border-zinc-700/50 flex items-center justify-center gap-6 text-sm text-zinc-400">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/>
                                    </svg>
                                    Drag to rotate
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                    Scroll to zoom
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                    </svg>
                                    F for fullscreen
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">

                    {{-- Status Card --}}
                    <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5">
                        <h3 class="text-sm font-semibold text-white mb-4">Status</h3>

                        @switch($product->status)
                            @case('ready')
                                <div class="flex items-center p-3 bg-green-500/10 border border-green-500/20 rounded-lg">
                                    <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-green-400">Ready</p>
                                        <p class="text-xs text-green-500/70">Viewer is live and shareable</p>
                                    </div>
                                </div>
                                @break
                            @case('processing')
                                <div class="flex items-center p-3 bg-blue-500/10 border border-blue-500/20 rounded-lg">
                                    <div class="w-8 h-8 bg-blue-500/20 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-blue-400">Processing</p>
                                        <p class="text-xs text-blue-500/70">Optimizing images...</p>
                                    </div>
                                </div>
                                @break
                            @case('failed')
                                <div class="flex items-center p-3 bg-red-500/10 border border-red-500/20 rounded-lg">
                                    <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-red-400">Failed</p>
                                        <p class="text-xs text-red-500/70">Processing error</p>
                                    </div>
                                </div>
                                @break
                            @default
                                <div class="flex items-center p-3 bg-zinc-700/30 border border-zinc-600/30 rounded-lg">
                                    <div class="w-8 h-8 bg-zinc-700/50 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-zinc-300">Draft</p>
                                        <p class="text-xs text-zinc-500">Waiting for images</p>
                                    </div>
                                </div>
                        @endswitch
                    </div>

                    {{-- Stats Card --}}
                    <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5">
                        <h3 class="text-sm font-semibold text-white mb-4">Stats</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-zinc-400">Images</span>
                                <span class="text-sm font-medium text-white">{{ $product->images->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-zinc-400">Views</span>
                                <span class="text-sm font-medium text-white">{{ number_format($product->view_count) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-zinc-400">Created</span>
                                <span class="text-sm font-medium text-white">{{ $product->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Share Card --}}
                    @if($product->isReady())
                        <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5" x-data="{ copied: null }">
                            <h3 class="text-sm font-semibold text-white mb-4">Share</h3>

                            {{-- Public Link --}}
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-zinc-400 mb-1.5">Public Link</label>
                                <div class="flex">
                                    <input type="text"
                                           value="{{ route('viewer.show', $product->public_token) }}"
                                           readonly
                                           class="flex-1 text-sm px-3 py-2 bg-zinc-900 border border-zinc-600 rounded-l-lg text-zinc-300 truncate focus:outline-none">
                                    <button @click="navigator.clipboard.writeText('{{ route('viewer.show', $product->public_token) }}'); copied = 'link'; window.showToast('Link copied!', 'success', 2000); setTimeout(() => copied = null, 2000)"
                                            class="px-3 py-2 bg-zinc-700 border border-l-0 border-zinc-600 rounded-r-lg hover:bg-zinc-600 transition-colors">
                                        <span x-show="copied !== 'link'">
                                            <svg class="w-4 h-4 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </span>
                                        <span x-show="copied === 'link'" x-cloak class="text-green-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                            </div>

                            {{-- Embed Code --}}
                            <div>
                                <label class="block text-xs font-medium text-zinc-400 mb-1.5">Embed Code</label>
                                <div class="relative">
                                    <textarea readonly rows="3"
                                              class="w-full text-xs px-3 py-2 bg-zinc-900 border border-zinc-600 rounded-lg text-zinc-400 font-mono resize-none focus:outline-none">{{ $product->embed_code }}</textarea>
                                    <button @click="navigator.clipboard.writeText(`{{ $product->embed_code }}`); copied = 'embed'; window.showToast('Embed code copied!', 'success', 2000); setTimeout(() => copied = null, 2000)"
                                            class="absolute top-2 right-2 p-1.5 bg-zinc-800 border border-zinc-600 rounded hover:bg-zinc-700 transition-colors">
                                        <span x-show="copied !== 'embed'">
                                            <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </span>
                                        <span x-show="copied === 'embed'" x-cloak class="text-green-500">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                            </div>

                            {{-- Open in new tab --}}
                            <div class="mt-4 pt-4 border-t border-zinc-700/50">
                                <a href="{{ route('viewer.show', $product->public_token) }}"
                                   target="_blank"
                                   class="flex items-center justify-center w-full px-4 py-2 bg-white text-zinc-900 text-sm font-medium rounded-lg hover:bg-zinc-100 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    Open Viewer
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Actions for non-ready states --}}
                    @if(!$product->isReady() && !$product->isProcessing())
                        <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5">
                            <h3 class="text-sm font-semibold text-white mb-4">Actions</h3>
                            <a href="{{ route('products.upload', $product) }}"
                               class="flex items-center justify-center w-full px-4 py-2.5 bg-white text-zinc-900 text-sm font-medium rounded-lg hover:bg-zinc-100 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                Upload Images
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    @if($product->isReady())
        <script src="{{ asset('js/viewer360.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('viewer-container');
                const loadingEl = document.getElementById('viewer-loading');
                const progressEl = document.getElementById('loading-progress');
                const images = JSON.parse(container.dataset.images);
                const config = JSON.parse(container.dataset.config);

                const viewer = new Viewer360('viewer-360', images, {
                    ...config,
                    onProgress: (percent) => {
                        if (progressEl) progressEl.textContent = Math.round(percent) + '%';
                    },
                    onReady: () => {
                        if (loadingEl) {
                            loadingEl.style.opacity = '0';
                            setTimeout(() => loadingEl.style.display = 'none', 300);
                        }
                    }
                });
            });
        </script>
    @endif

    @if($product->isProcessing())
        <script>
            function productShow() {
                return {
                    status: 'processing',
                    pollCount: 0,
                    pollInterval: null,

                    init() {
                        this.startPolling();
                    },

                    startPolling() {
                        this.pollInterval = setInterval(() => {
                            this.checkStatus();
                        }, 3000);
                    },

                    async checkStatus() {
                        this.pollCount++;
                        try {
                            const response = await fetch(window.location.href, {
                                headers: { 'Accept': 'application/json' }
                            });

                            // Check if page has changed (status updated)
                            const html = await response.text();
                            if (html.includes('"ready"') || html.includes('isReady')) {
                                window.showToast('Your 360° viewer is ready!', 'success');
                                setTimeout(() => location.reload(), 1000);
                                clearInterval(this.pollInterval);
                            } else if (html.includes('"failed"') || html.includes('hasFailed')) {
                                window.showToast('Processing failed. Please try again.', 'error');
                                setTimeout(() => location.reload(), 1000);
                                clearInterval(this.pollInterval);
                            }
                        } catch (error) {
                            console.error('Status check failed:', error);
                        }
                    }
                }
            }
        </script>
    @else
        <script>
            function productShow() {
                return {
                    status: '{{ $product->status }}',
                    pollCount: 0,
                    init() {}
                }
            }
        </script>
    @endif
    @endpush
</x-app-layout>
