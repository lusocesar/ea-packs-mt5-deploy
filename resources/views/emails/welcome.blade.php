<x-mail::message>
# {{ __('Bem-vindo ao EA Packs MT5, :name!', ['name' => $user->name]) }}

{{ __('O teu registo foi concluído com sucesso. Agora tens acesso à Central de Comando.') }}

---

## {{ __('3 Quick Wins para começar') }}

<x-mail::panel>
**1. Explora o Arsenal** — Vê os 3 packs e escolhe o que faz sentido para ti.
**2. Vê o vídeo de instalação** — 15 minutos e estás operacional.
**3. Junta-te à comunidade** — Telegram com traders e atualizações.
</x-mail::panel>

<x-mail::button :url="route('products', ['locale' => app()->getLocale()])">
{{ __('Ver Arsenal') }}
</x-mail::button>

---

{{ __('⚠️ IMPORTANTE: Testa sempre em conta demo primeiro. Nenhum bot garante lucros. O que garantimos: regras claras, stop-loss definido, e zero martingale.') }}

{{ __('Dúvidas? Responde a este email — respondemos em ≤48h.') }}

{{ __('Obrigado,') }}<br>
{{ config('app.name') }}
</x-mail::message>
