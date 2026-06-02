@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-void-light border border-amber/20 text-bone placeholder-ash-dark focus:border-amber focus:ring-amber/20 rounded-md shadow-sm']) }}>
