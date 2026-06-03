@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<div
    id="modal-{{ $name }}"
    data-modal-name="{{ $name }}"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50 hidden"
>
    <div
        class="modal-backdrop fixed inset-0 transform transition-all duration-300 opacity-0"
    >
        <div class="absolute inset-0 bg-void opacity-90"></div>
    </div>

    <div
        class="modal-content mb-6 bg-void-light border border-amber/20 rounded-lg overflow-hidden shadow-2xl transform transition-all duration-300 opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95 sm:w-full {{ $maxWidth }} sm:mx-auto"
    >
        {{ $slot }}
    </div>
</div>
