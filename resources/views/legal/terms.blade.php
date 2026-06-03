<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Documentação Legal') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">{{ __('Termos de Serviço') }}</h1>
                <p class="text-ash-light text-sm">{{ __('Última atualização: 2026-05-31') }}</p>
            </div>

            <div class="card-void p-8 corner-cut space-y-8 text-ash-light text-sm leading-relaxed">
                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">1. Definições</h2>
                    <ul class="space-y-2 list-disc pl-5">
                        <li><strong class="text-bone">"Software"</strong> — os Expert Advisors (EAs) distribuídos pela EApacksMT5, incluindo os ficheiros .ex5 e updates de segurança e correções de bugs gratuitos durante 12 meses após a compra.</li>
                        <li><strong class="text-bone">"Licença"</strong> — a autorização digital que permite usar o Software numa conta MT5 específica.</li>
                        <li><strong class="text-bone">"Cliente"</strong> — a pessoa que adquiriu a Licença.</li>
                        <li><strong class="text-bone">"Nós/EApacksMT5"</strong> — a entidade que comercializa o Software.</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">2. Licenciamento</h2>
                    <h3 class="text-lg font-medium text-bone mb-2">2.1. Escopo da Licença</h3>
                    <p class="mb-4">Cada Licença é <strong>vinculada a uma conta MT5 específica</strong> (número de conta + servidor/broker). O Cliente pode usar o Software <strong>apenas</strong> na conta(s) autorizada(s). Cada licença permite uso em até 3 contas MT5 simultâneas.</p>

                    <h3 class="text-lg font-medium text-bone mb-2">2.2. Proibições</h3>
                    <p class="mb-2">É expressamente proibido:</p>
                    <ul class="space-y-1 list-disc pl-5">
                        <li>Partilhar, revender, sublicenciar ou distribuir o Software a terceiros.</li>
                        <li>Usar o Software em contas MT5 não autorizadas.</li>
                        <li>Tentar remover, contornar ou desativar os mecanismos de proteção do Software.</li>
                        <li>Decompilar, fazer engenharia reversa ou modificar o Software.</li>
                    </ul>

                    <h3 class="text-lg font-medium text-bone mb-2 mt-4">2.3. Mecanismos de Proteção</h3>
                    <p>O Software inclui mecanismos técnicos de proteção: validação da conta MT5 no arranque, validação periódica online e revogação remota em caso de violação. O Cliente é informado <strong>de forma clara</strong> se a validação falhar. O Software <strong>nunca</strong> oculta problemas de licença.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">3. Coleta de Dados</h2>
                    <p class="mb-2">Para fins de licenciamento e segurança, recolhemos:</p>
                    <ul class="space-y-1 list-disc pl-5">
                        <li>Número da conta MT5</li>
                        <li>Nome do servidor/broker MT5</li>
                        <li>Endereço IP (para prevenção de fraude)</li>
                        <li>User-agent (para estatísticas)</li>
                    </ul>
                    <p class="mt-3">Consulta a nossa <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" class="text-amber hover:underline">Política de Privacidade</a> para mais detalhes.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">4. Revogação e Banimento</h2>
                    <h3 class="text-lg font-medium text-bone mb-2">4.1. Motivos para Revogação</h3>
                    <ul class="space-y-1 list-disc pl-5">
                        <li>Partilha da Licença com terceiros.</li>
                        <li>Uso em conta MT5 não autorizada.</li>
                        <li>Chargeback ou fraude de pagamento.</li>
                        <li>Violação destes Termos.</li>
                    </ul>

                    <h3 class="text-lg font-medium text-bone mb-2 mt-4">4.2. Grace Period</h3>
                    <p>Em caso de revogação, o Cliente tem um <strong>grace period de 7 dias</strong> para resolver a situação. Durante este período, o Software continua a funcionar.</p>

                    <h3 class="text-lg font-medium text-bone mb-2 mt-4">4.3. Banimento Permanente</h3>
                    <p>Contas MT5, brokers ou IPs podem ser banidos permanentemente em casos de fraude confirmada, brute force ou partilha massiva de licenças.</p>

                    <h3 class="text-lg font-medium text-bone mb-2 mt-4">4.4. Direito a Appeal</h3>
                    <p>O Cliente <strong>sempre</strong> tem direito a contactar <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a> para rever qualquer ação, receber uma explicação clara e solicitar reativação.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">5. Limitação de Responsabilidade</h2>
                    <p>O Software é fornecido "como está". Não garantimos lucros nem resultados específicos. O Cliente usa o Software por sua conta e risco. Esta não é uma oferta de investimento. Os resultados passados não garantem resultados futuros. O trading envolve <strong>risco significativo de perda</strong>.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">6. Lei Aplicável</h2>
                    <p>Estes Termos são regidos pela lei de Portugal. Qualquer disputa será resolvida nos tribunais de Portugal.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">7. Alterações</h2>
                    <p>Reservamo-nos o direito de alterar estes Termos a qualquer momento. Alterações significativas serão comunicadas por email com pelo menos 30 dias de antecedência.</p>
                </section>

                <div class="section-divider"></div>

                <p class="text-ash-dark text-sm text-center pt-4">
                    <strong class="text-bone">Contacto:</strong> <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a>
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
