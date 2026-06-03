<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-amber border border-transparent rounded-md font-semibold text-xs text-void uppercase tracking-widest hover:bg-amber-light focus:bg-amber-light active:bg-amber-dark focus:outline-none focus:ring-2 focus:ring-amber focus:ring-offset-2 focus:ring-offset-void transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
