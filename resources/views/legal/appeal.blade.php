<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Documentação Legal') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">{{ __('Política de Appeal') }}</h1>
                <p class="text-ash-light text-sm max-w-2xl mx-auto">{{ __('Princípio: Todos os clientes têm direito a rever qualquer ação automática tomada contra a sua conta ou licença.') }}</p>
            </div>

            <div class="card-void p-8 corner-cut space-y-8 text-ash-light text-sm leading-relaxed">
                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">1. Quando Podes Fazer Appeal</h2>
                    <p class="mb-3">Podes solicitar revisão nos seguintes casos:</p>
                    <ul class="space-y-2 list-disc pl-5">
                        <li>Licença revogada automaticamente.</li>
                        <li>Conta MT5 banida automaticamente.</li>
                        <li>IP banido automaticamente.</li>
                        <li>Broker banido automaticamente.</li>
                        <li>Qualquer outra ação do sistema automático.</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">2. Como Fazer Appeal</h2>

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium text-bone mb-2">Passo 1: Contactar Suporte</h3>
                            <p class="mb-2">Envia email para <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a> com:</p>
                            <ul class="space-y-1 list-disc pl-5">
                                <li><strong>Assunto:</strong> "APPEAL — [número da tua conta MT5]"</li>
                                <li><strong>Corpo:</strong> Número da conta MT5, email de registo, descrição do problema, por que achas que a ação foi um erro.</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-bone mb-2">Passo 2: Prazo</h3>
                            <ul class="space-y-1 list-disc pl-5">
                                <li>Resposta inicial: <strong>48 horas úteis</strong></li>
                                <li>Resolução: <strong>até 7 dias úteis</strong></li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-bone mb-2">Passo 3: Revisão</h3>
                            <p class="mb-2">Um humano irá:</p>
                            <ol class="space-y-1 list-decimal pl-5">
                                <li>Rever os logs de ativação.</li>
                                <li>Verificar se houve falsos positivos.</li>
                                <li>Decidir se a ação foi justificada.</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-bone mb-2">Passo 4: Resultado</h3>
                            <ul class="space-y-1 list-disc pl-5">
                                <li>Se a ação foi um erro: <strong>desfazemos imediatamente</strong> (reativação/desban).</li>
                                <li>Se a ação foi justificada: explicamos o motivo de forma clara.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">3. Garantias</h2>
                    <ul class="space-y-2 list-disc pl-5">
                        <li><strong class="text-bone">Nunca</strong> ignoramos um appeal.</li>
                        <li><strong class="text-bone">Nunca</strong> retaliasmos contra quem faz appeal.</li>
                        <li><strong class="text-bone">Sempre</strong> fornecemos explicação clara.</li>
                        <li><strong class="text-bone">Sempre</strong> respeitamos o direito a um processo justo.</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">4. Dados para o Appeal</h2>
                    <p class="mb-2">Para facilitar o teu appeal, inclui:</p>
                    <ul class="space-y-1 list-disc pl-5">
                        <li>Data em que a ação ocorreu</li>
                        <li>Mensagem de erro que recebeste (se houver)</li>
                        <li>Screenshots do MT5 (opcional)</li>
                        <li>Explicação da tua situação</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <p class="text-ash-dark text-sm text-center pt-4">
                    <strong class="text-bone">Contacto:</strong> <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a>
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
