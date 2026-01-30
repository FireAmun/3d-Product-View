<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('dashboard') }}" class="text-zinc-400 hover:text-white mr-3 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Create Product') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Progress Steps --}}
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-zinc-900">1</span>
                        </div>
                        <span class="ml-3 text-sm font-medium text-white">Create Product</span>
                    </div>
                    <div class="flex-1 h-px bg-zinc-700 mx-4"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-zinc-700 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-zinc-400">2</span>
                        </div>
                        <span class="ml-3 text-sm font-medium text-zinc-500">Upload Images</span>
                    </div>
                    <div class="flex-1 h-px bg-zinc-700 mx-4"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-zinc-700 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-zinc-400">3</span>
                        </div>
                        <span class="ml-3 text-sm font-medium text-zinc-500">Generate</span>
                    </div>
                </div>
            </div>

            <div class="bg-zinc-800/50 backdrop-blur-sm rounded-xl border border-zinc-700/50 p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-white">Product Details</h3>
                    <p class="text-sm text-zinc-400 mt-1">Enter the basic information for your 360° product viewer.</p>
                </div>

                <form method="POST" action="{{ route('products.store') }}">
                    @csrf

                    <div class="space-y-5">
                        {{-- Product Name --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-zinc-300 mb-1.5">
                                Product Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   placeholder="e.g., Nike Air Max 90"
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
                                      placeholder="Brief description of your product..."
                                      class="w-full px-3.5 py-2.5 bg-zinc-900 border border-zinc-600 rounded-lg text-white placeholder-zinc-500 focus:ring-2 focus:ring-white focus:border-white transition-colors resize-none">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-zinc-700/50">
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 bg-white text-zinc-900 text-sm font-medium rounded-lg hover:bg-zinc-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-white transition-all flex items-center">
                            Continue to Upload
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
