<div class="card-void corner-cut p-8 border border-blood/20">
    <div class="mb-6">
        <h2 class="text-xl font-serif font-bold text-blood">{{ __('Zona de Perigo') }}</h2>
        <p class="text-ash text-sm mt-1">{{ __('Eliminar a conta é irreversível. Todos os dados serão perdidos.') }}</p>
    </div>

    <button type="button" onclick="openModal('confirm-user-deletion')" class="btn-outline border-blood text-blood hover:bg-blood/10 px-6 py-3 text-sm corner-cut">
        {{ __('Eliminar Conta') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy', ['locale' => app()->getLocale()]) }}" class="p-6 bg-void-light">
            @csrf
            @method('delete')

            <h2 class="text-lg font-serif font-bold text-bone">
                {{ __('Tens a certeza que queres eliminar a tua conta?') }}
            </h2>

            <div class="mt-3 space-y-2">
                <p class="text-sm text-ash-light">
                    {{ __('Depois de eliminada, todos os recursos e dados serão permanentemente apagados. Introduz a tua password para confirmar.') }}
                </p>
                <div class="flex items-start gap-3 p-3 bg-blood/10 border border-blood/20 rounded">
                    <svg class="w-5 h-5 text-blood flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <p class="text-sm text-bone">
                        {{ __('Perderás o acesso a todas as compras, downloads e licenças associadas a esta conta. Esta ação não pode ser desfeita.') }}
                    </p>
                </div>
            </div>

            <div class="mt-6">
                <label for="delete-password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Password') }}</label>
                <input id="delete-password" name="password" type="password" required
                    class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition"
                    placeholder="{{ __('Password') }}">
                @error('password', 'userDeletion')
                    <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end gap-4">
                <button type="button" onclick="closeModal('confirm-user-deletion')" class="btn-outline px-4 py-2 text-sm corner-cut">
                    {{ __('Cancelar') }}
                </button>
                <button type="submit" class="px-4 py-2 bg-blood text-bone text-sm font-bold corner-cut hover:bg-blood/80 transition">
                    {{ __('Eliminar Conta') }}
                </button>
            </div>
        </form>
    </x-modal>
</div>

<script>
function openModal(name) {
    const modal = document.getElementById('modal-' + name);
    if (!modal) return;
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-y-hidden');

    // Animate in
    requestAnimationFrame(() => {
        const backdrop = modal.querySelector('.modal-backdrop');
        const content = modal.querySelector('.modal-content');
        if (backdrop) backdrop.classList.remove('opacity-0');
        if (content) {
            content.classList.remove('opacity-0', 'translate-y-4', 'sm:scale-95');
            content.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
        }
    });

    // Focus first input
    setTimeout(() => {
        const input = modal.querySelector('input:not([type="hidden"])');
        if (input) input.focus();
    }, 100);
}

function closeModal(name) {
    const modal = document.getElementById('modal-' + name);
    if (!modal) return;

    // Animate out
    const backdrop = modal.querySelector('.modal-backdrop');
    const content = modal.querySelector('.modal-content');
    if (backdrop) backdrop.classList.add('opacity-0');
    if (content) {
        content.classList.add('opacity-0', 'translate-y-4', 'sm:scale-95');
        content.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
    }

    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-y-hidden');
    }, 300);
}

// Close on backdrop click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-backdrop')) {
        const modal = e.target.closest('[id^="modal-"]');
        if (modal) {
            const name = modal.getAttribute('data-modal-name');
            if (name) closeModal(name);
        }
    }
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('[id^="modal-"]:not(.hidden)').forEach(modal => {
            const name = modal.getAttribute('data-modal-name');
            if (name) closeModal(name);
        });
    }
});

// Auto-open if validation errors exist
(function() {
    @if($errors->userDeletion->isNotEmpty())
        openModal('confirm-user-deletion');
    @endif
})();
</script>
