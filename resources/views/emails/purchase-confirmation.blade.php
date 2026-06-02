<x-mail::message>
# {{ __('Pagamento Confirmado, :name!', ['name' => $order->user->name]) }}

{{ __('O teu arsenal está pronto. Aqui estão os detalhes da tua compra:') }}

| | |
|---|---|
| **{{ __('Produto:') }}** | {{ $order->product->localized_name }} |
| **{{ __('Preço:') }}** | {{ $order->product->price_eur }} |
| **{{ __('Data:') }}** | {{ $order->paid_at ? $order->paid_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }} |

---

## {{ __('3 Quick Wins — faz isto agora') }}

<x-mail::panel>
**1. Download** — Acede à Biblioteca e faz download dos ficheiros.
**2. Vídeo de instalação** — 15 minutos passo-a-passo no teu email de amanhã.
**3. Conta demo** — Testa primeiro. Regra de ouro.
</x-mail::panel>

<x-mail::button :url="route('library', ['locale' => app()->getLocale()])">
{{ __('Aceder à Biblioteca') }}
</x-mail::button>

---

{{ __('⚠️ Lembrete: Testa sempre em conta demo primeiro. Cada bot tem stop-loss definido desde a abertura. Nenhum bot garante lucros.') }}

{{ __('Se tiveres alguma dúvida, responde a este email.') }}

{{ __('Obrigado,') }}<br>
{{ config('app.name') }}
</x-mail::message>
