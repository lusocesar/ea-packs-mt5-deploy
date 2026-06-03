@component('mail::message')
# 🚨 Alerta de Segurança Automático

**Tipo de Incidente:** {{ $fraud->type }}

**Licença Afetada:** {{ $fraud->licenseKey ?? 'N/A' }}

**Detalhes:**
{{ $fraud->details }}

**Ação Automática Tomada:**
{{ $fraud->autoAction }}

---

## ⚖️ Direitos do Cliente

O cliente **sempre** tem direito a:
1. **Contactar o suporte** em suporte@eapacksmt5.com para rever a situação
2. **Pedir appeal** — todas as ações automáticas são sujeitas a revisão manual
3. **Receber explicação clara** do motivo da ação

> **Princípio:** É melhor deixar passar 1 fraude do que punir 1 cliente legítimo.

---

*Este alerta foi gerado automaticamente pelo sistema de segurança do EApacksMT5.*
*Em caso de dúvida, contacta o suporte em suporte@eapacksmt5.com*

@component('mail::button', ['url' => config('app.url')])
Ir para o Site
@endcomponent

Obrigado,<br>
{{ config('app.name') }}
@endcomponent
