<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Definições de Campo') }}</span>
                <h1 class="text-4xl font-serif font-bold text-bone mt-2">{{ __('Perfil') }}</h1>
                <p class="text-ash-light mt-3">{{ __('Gerencia os teus dados e segurança.') }}</p>
            </div>

            <div class="space-y-8">
                @include('profile.partials.update-profile-information-form')
                @include('profile.partials.update-password-form')
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </section>
</x-app-layout>
