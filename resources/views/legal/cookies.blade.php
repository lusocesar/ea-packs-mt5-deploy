<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Documentação Legal') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">{{ __('Política de Cookies') }}</h1>
                <p class="text-ash-light text-sm">{{ __('Conformidade com a Diretiva ePrivacy e GDPR') }}</p>
            </div>

            <div class="card-void p-8 corner-cut space-y-8 text-ash-light text-sm leading-relaxed">
                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">1. O que são Cookies</h2>
                    <p>Cookies são pequenos ficheiros de texto que são armazenados no teu dispositivo quando visitas um website. Eles ajudam o site a lembrar as tuas preferências e a funcionar corretamente.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">2. Cookies que Utilizamos</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-amber/20">
                                    <th class="py-2 pr-4 text-bone font-medium">Categoria</th>
                                    <th class="py-2 pr-4 text-bone font-medium">Finalidade</th>
                                    <th class="py-2 text-bone font-medium">Base Legal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-amber/10">
                                    <td class="py-2 pr-4"><strong class="text-bone">Necessários</strong></td>
                                    <td class="py-2 pr-4">Sessão de utilizador, carrinho de compras, segurança (CSRF)</td>
                                    <td class="py-2">Interesse legítimo (funcionamento do site)</td>
                                </tr>
                                <tr class="border-b border-amber/10">
                                    <td class="py-2 pr-4"><strong class="text-bone">Preferências</strong></td>
                                    <td class="py-2 pr-4">Idioma selecionado, preferências de visualização</td>
                                    <td class="py-2">Consentimento</td>
                                </tr>
                                <tr class="border-b border-amber/10">
                                    <td class="py-2 pr-4"><strong class="text-bone">Analíticos</strong></td>
                                    <td class="py-2 pr-4">Estatísticas de uso anónimas (se ativado)</td>
                                    <td class="py-2">Consentimento</td>
                                </tr>
                                <tr>
                                    <td class="py-2 pr-4"><strong class="text-bone">Marketing</strong></td>
                                    <td class="py-2 pr-4">Não utilizamos cookies de marketing</td>
                                    <td class="py-2">N/A</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">3. Como Gerir Cookies</h2>
                    <p class="mb-3">Podes gerir as tuas preferências de cookies a qualquer momento clicando no botão "Gerir Cookies" no rodapé do site. Também podes:</p>
                    <ul class="space-y-1 list-disc pl-5">
                        <li>Bloquear todos os cookies nas definições do teu navegador.</li>
                        <li>Eliminar cookies existentes através das definições do navegador.</li>
                        <li>Usar modo de navegação privada/anónima.</li>
                    </ul>
                    <p class="mt-3">Nota: desativar cookies necessários pode afetar o funcionamento do site.</p>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">4. Cookies de Terceiros</h2>
                    <p>Utilizamos os seguintes serviços que podem definir cookies:</p>
                    <ul class="space-y-1 list-disc pl-5 mt-2">
                        <li><strong class="text-bone">Stripe</strong> — processamento de pagamentos (cookies de sessão de segurança).</li>
                        <li><strong class="text-bone">Cloudflare</strong> — proteção DDoS e CDN (cookies de segurança).</li>
                    </ul>
                </section>

                <div class="section-divider"></div>

                <section>
                    <h2 class="text-xl font-serif font-bold text-bone mb-4">5. Alterações</h2>
                    <p>Alterações a esta política serão comunicadas através do cookie banner e por email se tiveres uma conta registada.</p>
                </section>

                <div class="section-divider"></div>

                <p class="text-ash-dark text-sm text-center pt-4">
                    <strong class="text-bone">Contacto:</strong> <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a>
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
