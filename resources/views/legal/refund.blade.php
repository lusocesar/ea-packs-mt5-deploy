<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Documentação Legal') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">{{ __('Política de Reembolso') }}</h1>
                <p class="text-ash-light text-sm">{{ __('60 dias. Sem perguntas. Sem complicações.') }}</p>
            </div>

            <div class="card-void p-8 corner-cut space-y-8 text-ash-light text-sm leading-relaxed">
                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">1. Garantia de 60 Dias</h2>
                    <p class="mb-4">Tens <strong class="text-bone">60 dias</strong> a partir da data de compra para testar o Software sem risco. Se não estiveres satisfeito por qualquer motivo, devolvemos <strong class="text-bone">100% do investimento</strong>. Não fazemos perguntas. Não criamos obstáculos.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">2. Como Solicitar Reembolso</h2>
                    <ol class="space-y-3 list-decimal pl-5">
                        <li>Envia email para <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a> com assunto "REEMBOLSO — [número da ordem]".</li>
                        <li>Inclui o email de registo e o número da ordem (recebido no email de confirmação).</li>
                        <li>Processamos o reembolso em até <strong>5 dias úteis</strong>.</li>
                        <li>O valor é devolvido ao mesmo método de pagamento utilizado na compra (Stripe).</li>
                    </ol>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">3. Condições</h2>
                    <ul class="space-y-2 list-disc pl-5">
                        <li>O reembolso é válido apenas dentro do período de <strong>60 dias</strong> após a compra.</li>
                        <li>Cada cliente pode solicitar reembolso <strong>uma vez por produto</strong>.</li>
                        <li>Se a licença já foi revogada por violação dos Termos de Serviço, o direito a reembolso é perdido.</li>
                        <li>Reembolsos para contas banidas por fraude confirmada não são elegíveis.</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">4. Tempo de Processamento</h2>
                    <p>Após aprovação, o reembolso pode demorar entre <strong>3 a 10 dias úteis</strong> a aparecer no teu extrato bancário, dependendo do teu banco/instituição financeira.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">5. Lei Aplicável</h2>
                    <p>Esta política está em conformidade com o Código do Consumidor Português (Decreto-Lei n.º 24/96, de 31 de julho) e as diretivas de proteção do consumidor da UE. Para clientes no Brasil, respeitamos o CDC (Código de Defesa do Consumidor) Art. 49 — direito de arrependimento em 7 dias.</p>
                </section>

                <div class="section-divider"></div>

                <p class="text-ash-dark text-sm text-center pt-4">
                    <strong class="text-bone">Contacto:</strong> <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a>
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
