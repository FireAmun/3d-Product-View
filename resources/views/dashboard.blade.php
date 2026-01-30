<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-transparent rounded-lg font-medium text-sm text-zinc-900 hover:bg-zinc-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-800 focus:ring-white transition-all duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Product
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                {{-- Total Products --}}
                <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5 hover:border-zinc-600 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 bg-zinc-700/50 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-zinc-500 uppercase tracking-wide">Total</span>
                    </div>
                    <p class="text-3xl font-semibold text-white mt-4">{{ $stats['total_products'] }}</p>
                    <p class="text-sm text-zinc-400 mt-1">Products</p>
                </div>

                {{-- Ready --}}
                <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5 hover:border-green-500/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 bg-green-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-green-500 uppercase tracking-wide">Live</span>
                    </div>
                    <p class="text-3xl font-semibold text-white mt-4">{{ $stats['ready_products'] }}</p>
                    <p class="text-sm text-zinc-400 mt-1">Ready</p>
                </div>

                {{-- Processing --}}
                <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5 hover:border-yellow-500/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 bg-yellow-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-500 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-yellow-500 uppercase tracking-wide">Active</span>
                    </div>
                    <p class="text-3xl font-semibold text-white mt-4">{{ $stats['processing_products'] }}</p>
                    <p class="text-sm text-zinc-400 mt-1">Processing</p>
                </div>

                {{-- Total Views --}}
                <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-5 hover:border-blue-500/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-blue-500 uppercase tracking-wide">Analytics</span>
                    </div>
                    <p class="text-3xl font-semibold text-white mt-4">{{ number_format($stats['total_views']) }}</p>
                    <p class="text-sm text-zinc-400 mt-1">Total Views</p>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-700/50 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-white">Your Products</h3>
                    @if($products->isNotEmpty())
                        <span class="text-sm text-zinc-400">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</span>
                    @endif
                </div>

                @if($products->isEmpty())
                    {{-- Empty State --}}
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-zinc-700/50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium text-white mb-2">No products yet</h4>
                        <p class="text-zinc-400 mb-8 max-w-sm mx-auto">Create your first 360° product viewer to showcase your products with interactive rotation.</p>
                        <a href="{{ route('products.create') }}"
                           class="inline-flex items-center px-5 py-2.5 bg-white border border-transparent rounded-lg font-medium text-sm text-zinc-900 hover:bg-zinc-100 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Create Your First Product
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 p-5">
                        @foreach($products as $product)
                            <a href="{{ route('products.show', $product) }}"
                               class="group block bg-zinc-900/50 rounded-xl border border-zinc-700/50 overflow-hidden hover:border-zinc-600 hover:bg-zinc-800/50 transition-all duration-200">
                                {{-- Product Thumbnail --}}
                                <div class="aspect-square bg-zinc-800 relative overflow-hidden">
                                    @if($product->images->first())
                                        <img src="{{ $product->images->first()->viewer_url }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                             loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-12 h-12 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    {{-- Status Badge --}}
                                    <div class="absolute top-3 right-3">
                                        @switch($product->status)
                                            @case('ready')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400 backdrop-blur-sm border border-green-500/30">
                                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                                                    Ready
                                                </span>
                                                @break
                                            @case('processing')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400 backdrop-blur-sm border border-yellow-500/30">
                                                    <svg class="w-3 h-3 mr-1.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    Processing
                                                </span>
                                                @break
                                            @case('failed')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400 backdrop-blur-sm border border-red-500/30">
                                                    <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1.5"></span>
                                                    Failed
                                                </span>
                                                @break
                                            @default
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-zinc-500/20 text-zinc-400 backdrop-blur-sm border border-zinc-500/30">
                                                    <span class="w-1.5 h-1.5 bg-zinc-400 rounded-full mr-1.5"></span>
                                                    Draft
                                                </span>
                                        @endswitch
                                    </div>

                                    {{-- Hover Overlay --}}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-end justify-center pb-4">
                                        <span class="text-white text-sm font-medium flex items-center">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View Details
                                        </span>
                                    </div>
                                </div>

                                {{-- Product Info --}}
                                <div class="p-4">
                                    <h4 class="font-medium text-white group-hover:text-zinc-200 truncate">{{ $product->name }}</h4>
                                    <div class="flex items-center justify-between mt-2 text-sm">
                                        <span class="text-zinc-500">{{ $product->images_count }} {{ Str::plural('image', $product->images_count) }}</span>
                                        <span class="text-zinc-400 flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ number_format($product->view_count) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if($products->hasPages())
                        <div class="px-5 py-4 border-t border-zinc-700/50">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
