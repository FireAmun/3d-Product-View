@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-zinc-900 border-zinc-600 text-white placeholder-zinc-500 focus:border-white focus:ring-white rounded-lg']) }}>
