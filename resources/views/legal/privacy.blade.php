<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Documentação Legal') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">{{ __('Política de Privacidade') }}</h1>
                <p class="text-ash-light text-sm">{{ __('Última atualização: 2026-05-31') }} | {{ __('Conformidade: GDPR, LGPD, CCPA, POPIA') }}</p>
            </div>

            <div class="card-void p-8 corner-cut space-y-8 text-ash-light text-sm leading-relaxed">
                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">1. Controlador de Dados</h2>
                    <p class="mb-1"><strong class="text-bone">EApacksMT5</strong></p>
                    <p class="mb-1">Email: <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a></p>
                    <p>Website: <a href="https://eapacksmt5.com" class="text-amber hover:underline">https://eapacksmt5.com</a></p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">2. Dados que Recolhemos</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-amber/20">
                                    <th class="py-2 pr-4 text-bone font-medium">Dado</th>
                                    <th class="py-2 pr-4 text-bone font-medium">Finalidade</th>
                                    <th class="py-2 text-bone font-medium">Base Legal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Nome e email</td><td class="py-2 pr-4">Registo, compra, suporte</td><td class="py-2">Execução de contrato</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Número conta MT5</td><td class="py-2 pr-4">Licenciamento</td><td class="py-2">Legítimo interesse (art. 6.1(f) GDPR): validação técnica obrigatória para funcionamento do software; sem este dado, o licenciamento é impossível.</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Servidor/broker MT5</td><td class="py-2 pr-4">Licenciamento</td><td class="py-2">Legítimo interesse (art. 6.1(f) GDPR): validação técnica obrigatória para funcionamento do software; sem este dado, o licenciamento é impossível.</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Endereço IP</td><td class="py-2 pr-4">Prevenção de fraude</td><td class="py-2">Legítimo interesse (art. 6.1(f) GDPR): deteção de partilha de licenças e ataques brute force; risco de perda financeira sem esta proteção.</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">User-agent</td><td class="py-2 pr-4">Estatísticas de uso</td><td class="py-2">Legítimo interesse (art. 6.1(f) GDPR): análise anónima de compatibilidade de plataformas; não identifica o utilizador.</td></tr>
                                <tr><td class="py-2 pr-4">Dados de pagamento</td><td class="py-2 pr-4">Processamento de pagamento</td><td class="py-2">Execução de contrato</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4"><strong class="text-bone">NÃO recolhemos:</strong></p>
                    <ul class="space-y-1 list-disc pl-5 mt-1">
                        <li>Dados de trading (posições, lucros, estratégias)</li>
                        <li>Dados de identificação oficial (passaporte, CC)</li>
                        <li>Dados sensíveis (saúde, convicções políticas, etc.)</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">3. Como Usamos os Dados</h2>
                    <ul class="space-y-2 list-disc pl-5">
                        <li><strong class="text-bone">Licenciamento:</strong> Validar que o Software está a ser usado na conta autorizada.</li>
                        <li><strong class="text-bone">Segurança:</strong> Prevenir partilha de licenças e ataques de brute force.</li>
                        <li><strong class="text-bone">Suporte:</strong> Responder a pedidos de ajuda.</li>
                        <li><strong class="text-bone">Estatísticas:</strong> Melhorar o Software (anónimo).</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">4. Retenção de Dados</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-amber/20">
                                    <th class="py-2 pr-4 text-bone font-medium">Tipo de Dado</th>
                                    <th class="py-2 text-bone font-medium">Período de Retenção</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Dados de conta (nome, email)</td><td class="py-2">Enquanto a conta existir + 2 anos</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Dados de licença (conta MT5, broker)</td><td class="py-2">Enquanto a licença existir + 2 anos</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Logs de ativação (IP, user-agent)</td><td class="py-2">12 meses</td></tr>
                                <tr class="border-b border-amber/10"><td class="py-2 pr-4">Dados de pagamento</td><td class="py-2">5 anos (obrigação fiscal)</td></tr>
                                <tr><td class="py-2 pr-4">Dados de blacklist (banidos)</td><td class="py-2">Permanente (justificado por segurança)</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">5. Partilha de Dados</h2>
                    <p class="mb-2"><strong class="text-bone">Não vendemos nem partilhamos</strong> dados pessoais com terceiros para fins comerciais.</p>
                    <p class="mb-2">Partilhamos dados apenas com:</p>
                    <ul class="space-y-1 list-disc pl-5">
                        <li><strong class="text-bone">Stripe</strong> — processamento de pagamentos.</li>
                        <li><strong class="text-bone">Resend</strong> — envio de emails (se configurado).</li>
                        <li><strong class="text-bone">Autoridades</strong> — apenas quando legalmente obrigados.</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">6. Direitos do Titular dos Dados</h2>
                    <p class="mb-3">De acordo com o GDPR, LGPD, CCPA e outras leis, tens direito a:</p>
                    <ol class="space-y-2 list-decimal pl-5">
                        <li><strong class="text-bone">Acesso</strong> — Saber que dados temos sobre ti.</li>
                        <li><strong class="text-bone">Retificação</strong> — Corrigir dados incorretos.</li>
                        <li><strong class="text-bone">Eliminação</strong> ("direito a ser esquecido") — Pedir a eliminação dos teus dados.</li>
                        <li><strong class="text-bone">Limitação</strong> — Restringir o processamento.</li>
                        <li><strong class="text-bone">Portabilidade</strong> — Receber os teus dados num formato legível (JSON).</li>
                        <li><strong class="text-bone">Oposição</strong> — Opor-te ao processamento.</li>
                        <li><strong class="text-bone">Appeal</strong> — Rever decisões automáticas (ex: banimento).</li>
                    </ol>
                    <p class="mt-4">Para exercer estes direitos, contacta: <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a></p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">7. Segurança</h2>
                    <ul class="space-y-2 list-disc pl-5">
                        <li>Criptografia SSL/TLS em todas as comunicações.</li>
                        <li>Acesso restrito aos dados (autenticação obrigatória).</li>
                        <li>Backups regulares e encriptados.</li>
                        <li>Monitorização de acessos suspeitos.</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">8. Transferências Internacionais</h2>
                    <p>Se os dados forem transferidos para fora do EEE (Espaço Económico Europeu), usamos cláusulas contratuais tipo da Comissão Europeia ou transferimos apenas para países com decisão de adequação da UE.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">9. Alterações</h2>
                    <p>Alterações serão comunicadas por email. Alterações significativas requerem o teu consentimento explícito.</p>
                </section>

                <div class="section-divider"></div>

                <p class="text-ash-dark text-sm text-center pt-4">
                    <strong class="text-bone">Contacto:</strong> <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a>
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
