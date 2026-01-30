<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('products.show', $product) }}" class="text-zinc-400 hover:text-white mr-3 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Edit Product') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Edit Form --}}
            <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-6 mb-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-white">Product Details</h3>
                    <p class="text-sm text-zinc-400 mt-1">Update your product information.</p>
                </div>

                <form method="POST" action="{{ route('products.update', $product) }}">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-5">
                        {{-- Product Name --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-zinc-300 mb-1.5">
                                Product Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $product->name) }}"
                                   required
                                   class="w-full px-3.5 py-2.5 bg-zinc-900 border border-zinc-600 rounded-lg text-white placeholder-zinc-500 focus:ring-2 focus:ring-white focus:border-white transition-colors">
                            @error('name')
                                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-zinc-300 mb-1.5">
                                Description <span class="text-zinc-500">(optional)</span>
                            </label>
                            <textarea name="description"
                                      id="description"
                                      rows="3"
                                      class="w-full px-3.5 py-2.5 bg-zinc-900 border border-zinc-600 rounded-lg text-white placeholder-zinc-500 focus:ring-2 focus:ring-white focus:border-white transition-colors resize-none">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Visibility --}}
                        <div class="pt-4 border-t border-zinc-700/50">
                            <label class="flex items-center justify-between cursor-pointer">
                                <div>
                                    <p class="text-sm font-medium text-zinc-300">Public Visibility</p>
                                    <p class="text-xs text-zinc-500 mt-0.5">Allow anyone with the link to view this product</p>
                                </div>
                                <div class="relative" x-data="{ enabled: {{ $product->is_public ? 'true' : 'false' }} }">
                                    <input type="hidden" name="is_public" :value="enabled ? '1' : '0'">
                                    <button type="button"
                                            @click="enabled = !enabled"
                                            :class="enabled ? 'bg-green-600' : 'bg-zinc-600'"
                                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                        <span :class="enabled ? 'translate-x-6' : 'translate-x-1'"
                                              class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                                    </button>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-between mt-8 pt-6 border-t border-zinc-700/50">
                        <a href="{{ route('products.upload', $product) }}"
                           class="text-sm font-medium text-zinc-400 hover:text-white transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            Manage Images
                        </a>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('products.show', $product) }}"
                               class="px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white transition-colors">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-white text-zinc-900 text-sm font-medium rounded-lg hover:bg-zinc-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-white transition-all">
                                Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Danger Zone --}}
            <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-red-400 mb-2">Danger Zone</h3>
                <p class="text-sm text-red-400/70 mb-4">Deleting this product will permanently remove all images and viewer data. This action cannot be undone.</p>

                <form method="POST"
                      action="{{ route('products.destroy', $product) }}"
                      onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-red-500 transition-colors">
                        Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
