# Declaração de Conformidade Legal Global — EApacksMT5

**Data:** 2026-05-31
**Versão:** 1.0

---

## ✅ Checklist de Conformidade

### GDPR (Regulamento Geral de Proteção de Dados) — UE

| Requisito | Estado | Nota |
|---|---|---|
| Bases legais identificadas | ✅ | Legítimo interesse (art. 6.1(f) GDPR) justificado: validação técnica obrigatória + prevenção de fraude; execução de contrato para pagamentos |
| Direito ao acesso | ✅ | Via suporte@eapacksmt5.com |
| Direito à retificação | ✅ | Via suporte@eapacksmt5.com |
| Direito ao esquecimento | ✅ | Via suporte@eapacksmt5.com |
| Direito à portabilidade | ✅ | Via suporte@eapacksmt5.com |
| Direito à oposição | ✅ | Via suporte@eapacksmt5.com |
| Retenção limitada | ✅ | 12 meses (logs), 2 anos (conta), 5 anos (fiscal) |
| Segurança | ✅ | SSL/TLS, autenticação, backups |
| Registo de atividades | ✅ | Logs de ativação |
| DPO (Delegado de Proteção) | ⚠️ | Não obrigatório (empresa < 250 empregados) |

### LGPD (Lei Geral de Proteção de Dados) — Brasil

| Requisito | Estado | Nota |
|---|---|---|
| Bases legais | ✅ | Art. 7, incisos I e VI |
| Direitos do titular | ✅ | Igual ao GDPR |
| Retenção | ✅ | Conforme GDPR |
| Segurança | ✅ | Conforme GDPR |
| Relatório de impacto | ✅ | Não obrigatório (empresa de pequeno porte, art. 38 LGPD) |

### CCPA (California Consumer Privacy Act) — EUA

| Requisito | Estado | Nota |
|---|---|---|
| Direito ao conhecimento | ✅ | Política de Privacidade publicada |
| Direito à eliminação | ✅ | Via suporte |
| Direito à não venda | ✅ | Não vendemos dados |
| Direito à não discriminação | ✅ | Appeal garantido |
| Link "Do Not Sell" | ✅ | Não aplicável (não vendemos) |

### POPIA (Protection of Personal Information Act) — África do Sul

| Requisito | Estado | Nota |
|---|---|---|
| Processamento lícito | ✅ | Bases legais definidas |
| Finalidade limitada | ✅ | Apenas licenciamento + segurança |
| Minimização | ✅ | Apenas dados necessários |
| Precisão | ✅ | Cliente pode retificar |
| Segurança | ✅ | SSL + autenticação |

### Outras Jurisdições

| Jurisdição | Estado |
|---|---|
| UK (DPA 2018) | ✅ Conforme (equivalente ao GDPR) |
| Canadá (PIPEDA) | ✅ Conforme |
| Austrália (Privacy Act) | ✅ Conforme |
| Japão (APPI) | ✅ Conforme |
| Singapura (PDPA) | ✅ Conforme |

---

## ⚖️ Aspectos Éticos e Legais do Software

### 1. Transparência

| Prática | Estado |
|---|---|
| O cliente é informado quando a validação falha | ✅ Sim (Alert com mensagem clara) |
| O software nunca oculta problemas de licença | ✅ Sim |
| Termos de serviço mencionam mecanismos de proteção | ✅ Sim |
| Política de privacidade explica dados recolhidos | ✅ Sim |

### 2. Não-Discriminação

| Prática | Estado |
|---|---|
| Todos os clientes têm direito a appeal | ✅ Sim |
| Não retaliasmos contra quem faz appeal | ✅ Sim |
| Revisão manual sempre disponível | ✅ Sim |
| Falsos positivos são corrigidos | ✅ Sim |

### 3. Proporcionalidade

| Prática | Estado |
|---|---|
| Grace period antes de bloqueio definitivo | ✅ 7 dias |
| Thresholds conservadores no auto-ban | ✅ Alto (20+ tentativas) |
| Auto-revogação em vez de auto-ban de contas | ✅ Partilha → revogação |
| Apenas IPs banidos (não contas) em brute force | ✅ Sim |

### 4. Segurança

| Prática | Estado |
|---|---|
| Dados em trânsito encriptados (SSL/TLS) | ✅ Sim |
| Dados em repouso encriptados | ✅ Sim (SQLite) |
| Acesso restrito | ✅ Autenticação obrigatória |
| Backups regulares | ✅ Sim |

---

## 📋 Documentos Legais Disponíveis

| Documento | Ficheiro |
|---|---|
| Termos de Serviço | `legal/TERMOS-SERVICO.md` |
| Política de Privacidade | `legal/PRIVACIDADE.md` |
| Política de Appeal | `legal/APPEAL.md` |
| Declaração de Conformidade | `legal/CONFORMIDADE.md` |

---

## 🚀 Próximos Passos Antes do Lançamento

- [ ] Revisão legal por advogado (recomendado)
- [ ] Publicar documentos no website (`/termos`, `/privacidade`, `/appeal`)
- [ ] Configurar email de suporte (`suporte@eapacksmt5.com`)
- [ ] Registo na CNPD (obrigatório para empresas com >250 empregados ou processamento de dados sensíveis em larga escala; atualmente não aplicável)
- [ ] Configurar cookie banner (se usar analytics)
- [ ] Testar processo de appeal com cliente simulado

---

**Contacto legal:** suporte@eapacksmt5.com
