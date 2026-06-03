#!/usr/bin/env python3
"""
Legal Review Agent — EApacksMT5
================================
Agente revisor legal pre-bar (estudante de direito, 6 meses fora da ordem).
Revisa documentos legais, código Laravel e gera relatório de conformidade.

Uso:
    cd /path/to/projeto-mt5/v3
    python scripts/legal-review-agent.py

Output:
    docs/legal-review-report.md
"""

import re
import os
import sys
import json
from pathlib import Path
from datetime import datetime
from dataclasses import dataclass, field, asdict
from typing import Optional

# ───────────────────────────────────────────────
# CONFIGURAÇÃO
# ───────────────────────────────────────────────
PROJECT_ROOT = Path(__file__).parent.parent.resolve()
LEGAL_DIR = PROJECT_ROOT / "legal"
VIEWS_DIR = PROJECT_ROOT / "resources" / "views"
ROUTES_DIR = PROJECT_ROOT / "routes"
APP_DIR = PROJECT_ROOT / "app"
OUTPUT_FILE = PROJECT_ROOT / "docs" / "legal-review-report.md"

SEVERITY_WEIGHTS = {"critical": 10, "high": 6, "medium": 3, "low": 1}


# ───────────────────────────────────────────────
# DATA CLASSES
# ───────────────────────────────────────────────
@dataclass
class Finding:
    category: str          # document | site | code | jurisdiction
    severity: str          # critical | high | medium | low
    title: str
    description: str
    recommendation: str
    reference: str = ""    # artigo de lei ou best practice
    file_path: str = ""

@dataclass
class ScoreCard:
    name: str
    score: int             # 0-100
    max_score: int
    findings: list = field(default_factory=list)


# ───────────────────────────────────────────────
# MOTOR DE REVISÃO DE DOCUMENTOS
# ───────────────────────────────────────────────
class DocumentReviewer:
    """Revisa os 4 documentos legais MD por cláusulas obrigatórias."""

    REQUIRED_CLAUSES = {
        "TERMOS-SERVICO.md": {
            "Definições": ["Software", "Licença", "Cliente", "EApacksMT5"],
            "Licenciamento": ["vinculada", "conta MT5", "proibições", "revender"],
            "Proteção": ["mecanismos", "validação", "revogação"],
            "Grace Period": ["grace period", "7 dias"],
            "Appeal": ["appeal", "suporte@eapacksmt5.com"],
            "Limitação": ["como está", "risco"],
            "Lei Aplicável": ["Portugal", "tribunais"],
            "Alterações": ["alterar", "email"],
        },
        "PRIVACIDADE.md": {
            "Controlador": ["Controlador", "EApacksMT5", "suporte@eapacksmt5.com"],
            "Dados": ["Número conta MT5", "Servidor", "IP", "User-agent"],
            "Finalidade": ["Licenciamento", "Segurança", "Suporte"],
            "Retenção": ["12 meses", "2 anos", "5 anos"],
            "Partilha": ["Stripe", "Resend", "não vendemos"],
            "Direitos": ["Acesso", "Retificação", "Eliminação", "Portabilidade"],
            "Segurança": ["SSL", "TLS", "encript"],
            "Transferências": ["cláusulas contratuais", "adequação"],
            "Alterações": ["email", "consentimento"],
        },
        "APPEAL.md": {
            "Quando": ["revogada", "banida", "IP banido"],
            "Como": ["suporte@eapacksmt5.com", "APPEAL"],
            "Prazo": ["48 horas", "7 dias"],
            "Revisão": ["humano", "logs", "falsos positivos"],
            "Resultado": ["desfazemos", "explicamos"],
            "Garantias": ["ignoramos", "retaliasmos"],
        },
        "CONFORMIDADE.md": {
            "GDPR": ["GDPR", "bases legais", "direitos"],
            "LGPD": ["LGPD", "Art. 7"],
            "CCPA": ["CCPA", "não venda"],
            "POPIA": ["POPIA", "lícito"],
            "Transparência": ["Alert", "transpar"],
            "Proporcionalidade": ["grace period", "conservadores"],
        },
    }

    def __init__(self):
        self.findings: list[Finding] = []
        self.documents: dict[str, str] = {}

    def load_documents(self):
        for filename in self.REQUIRED_CLAUSES:
            path = LEGAL_DIR / filename
            if path.exists():
                self.documents[filename] = path.read_text(encoding="utf-8")
            else:
                self.findings.append(Finding(
                    category="document",
                    severity="critical",
                    title=f"Documento ausente: {filename}",
                    description=f"O ficheiro legal {filename} não foi encontrado em {LEGAL_DIR}.",
                    recommendation="Criar o documento legal obrigatório.",
                    reference="GDPR Art. 12-14, LGPD Art. 9"
                ))

    def check_clauses(self):
        for filename, sections in self.REQUIRED_CLAUSES.items():
            if filename not in self.documents:
                continue
            text = self.documents[filename].lower()
            for section, keywords in sections.items():
                missing = [kw for kw in keywords if kw.lower() not in text]
                if missing:
                    self.findings.append(Finding(
                        category="document",
                        severity="high" if section in ["Direitos", "Grace Period", "Appeal"] else "medium",
                        title=f"{filename}: Secção '{section}' incompleta",
                        description=f"Palavras-chave ausentes: {', '.join(missing)}",
                        recommendation=f"Adicionar cláusulas que cubram: {', '.join(missing)}",
                        reference="GDPR Art. 12-14; LGPD Art. 9; CCPA § 1798.100"
                    ))

    def check_ambiguous_terms(self):
        """Deteta termos vagos que um advogado não usaria."""
        ambiguous = [
            ("quaisquer updates", "Especifique o âmbito de updates (gratuitos vs pagos)."),
            ("podemos alterar", "Adicionar cláusula de notificação com prazo mínimo (ex: 30 dias)."),
            ("se aplicável", "Remover ambiguidade — definir quando é aplicável."),
        ]
        for filename, text in self.documents.items():
            for term, rec in ambiguous:
                if term.lower() in text.lower():
                    self.findings.append(Finding(
                        category="document",
                        severity="medium",
                        title=f"{filename}: Termo ambíguo detectado",
                        description=f"O termo '{term}' é vago do ponto de vista legal.",
                        recommendation=rec,
                        reference="GDPR Art. 12(1) — informação em linguagem clara"
                    ))

    def check_missing_documents(self):
        """Verifica documentos legais que deveriam existir mas não existem."""
        required = {
            "REFUND.md": "Política de Reembolso — obrigatória para Stripe e leis de consumo (Portugal, Brasil, EU).",
            "COOKIES.md": "Política de Cookies — obrigatória na UE (ePrivacy Directive).",
            "DPA.md": "Data Processing Agreement — obrigatório se usar subprocessadores (Stripe, Resend, Cloudflare).",
            "EULA.md": "End User License Agreement — separado dos Termos de Serviço para software.",
        }
        for filename, desc in required.items():
            path = LEGAL_DIR / filename
            if not path.exists():
                self.findings.append(Finding(
                    category="document",
                    severity="high",
                    title=f"Documento legal ausente: {filename}",
                    description=desc,
                    recommendation=f"Criar {filename} em {LEGAL_DIR}/",
                    reference="Diretiva ePrivacy 2002/58/CE; Código do Consumidor Português Art. 10º; LGPD Art. 39"
                ))

    def review(self) -> list[Finding]:
        self.load_documents()
        self.check_clauses()
        self.check_ambiguous_terms()
        self.check_missing_documents()
        return self.findings


# ───────────────────────────────────────────────
# MOTOR DE REVISÃO DE SITE
# ───────────────────────────────────────────────
class SiteReviewer:
    """Revisa views, rotas e elementos visuais do site."""

    REQUIRED_ROUTES = [
        ("/termos", "Termos de Serviço"),
        ("/privacidade", "Política de Privacidade"),
        ("/appeal", "Política de Appeal"),
        ("/reembolso", "Política de Reembolso"),
        ("/cookies", "Política de Cookies"),
    ]

    def __init__(self):
        self.findings: list[Finding] = []

    def scan_views(self):
        """Verifica se o footer tem links para documentos legais."""
        footer_paths = list(VIEWS_DIR.rglob("*footer*")) + list(VIEWS_DIR.rglob("*app.blade.php"))
        footer_found = False
        legal_links_found = False
        cookie_banner_found = False
        risk_disclaimer_found = False
        email_visible = False
        terms_checkbox = False

        for view_path in VIEWS_DIR.rglob("*.blade.php"):
            text = view_path.read_text(encoding="utf-8").lower()

            if "footer" in text or "</footer>" in text:
                footer_found = True
                # Ver links legais no footer
                if any(k in text for k in ["termos", "privacidade", "appeal", "legal"]):
                    legal_links_found = True

            if any(k in text for k in ["cookie", "consent", "gdpr-banner", "cookie-banner"]):
                cookie_banner_found = True

            if "suporte@eapacksmt5.com" in text.lower():
                email_visible = True

            if "risco" in text and "perda" in text:
                risk_disclaimer_found = True

            if any(k in text for k in ["aceito os termos", "terms of service", "li e aceito", "checkbox"]):
                terms_checkbox = True

        if not footer_found:
            self.findings.append(Finding(
                category="site",
                severity="medium",
                title="Footer não identificado nas views",
                description="Não foi possível localizar um elemento <footer> nas views Blade.",
                recommendation="Adicionar um footer consistente com links legais em todas as páginas.",
                reference="GDPR Art. 12 — informação facilmente acessível"
            ))

        if not legal_links_found:
            self.findings.append(Finding(
                category="site",
                severity="critical",
                title="Links para documentos legais ausentes no footer",
                description="O footer do site não contém links para Termos, Privacidade ou Appeal.",
                recommendation="Adicionar links no footer para /termos, /privacidade, /appeal, /reembolso.",
                reference="GDPR Art. 12-13; LGPD Art. 9; CCPA § 1798.130"
            ))

        if not cookie_banner_found:
            self.findings.append(Finding(
                category="site",
                severity="high",
                title="Cookie banner / consentimento ausente",
                description="Não foi detetado nenhum banner de cookies ou mecanismo de consentimento.",
                recommendation="Implementar cookie banner com opções 'Aceitar', 'Rejeitar', 'Gerir Preferências'.",
                reference="Diretiva ePrivacy 2002/58/CE Art. 5(3); GDPR Art. 7"
            ))

        if not risk_disclaimer_found:
            self.findings.append(Finding(
                category="site",
                severity="medium",
                title="Disclaimer de risco ausente ou insuficiente",
                description="Não foi detetado um disclaimer claro sobre o risco de perda no trading.",
                recommendation="Adicionar disclaimer visível antes da compra: 'Trading envolve risco significativo de perda.'",
                reference="ESMA Guidelines; MiFID II Art. 24(4)"
            ))
        else:
            # Já tem o disclaimer ESMA no footer, mas vamos verificar se está nas páginas de produto
            product_views = list(VIEWS_DIR.rglob("*product*.blade.php"))
            for pv in product_views:
                text = pv.read_text(encoding="utf-8").lower()
                if "risco" not in text or "perda" not in text:
                    self.findings.append(Finding(
                        category="site",
                        severity="medium",
                        title=f"Página de produto sem disclaimer de risco: {pv.name}",
                        description="A página de produto não contém o aviso de rigo obrigatório antes do checkout.",
                        recommendation="Adicionar disclaimer de risco visível na página de cada produto, antes do botão de compra.",
                        reference="ESMA Guidelines on CFDs and forex; MiFID II"
                    ))

        if not email_visible:
            self.findings.append(Finding(
                category="site",
                severity="high",
                title="Email de contacto/suporte não visível no site",
                description="O email suporte@eapacksmt5.com não foi encontrado nas views Blade.",
                recommendation="Adicionar email de suporte visível no footer e na página de contacto.",
                reference="GDPR Art. 13(1)(a); LGPD Art. 9"
            ))

        if not terms_checkbox:
            self.findings.append(Finding(
                category="site",
                severity="high",
                title="Checkbox de aceitação de termos ausente no registo/checkout",
                description="Não foi detetado checkbox para aceitação explícita dos Termos de Serviço.",
                recommendation="Adicionar checkbox obrigatório 'Li e aceito os Termos de Serviço e Política de Privacidade' no registo e checkout.",
                reference="GDPR Art. 7 — consentimento livre, específico e informado"
            ))

    def scan_routes(self):
        """Verifica se as rotas legais existem."""
        routes_file = ROUTES_DIR / "web.php"
        if not routes_file.exists():
            self.findings.append(Finding(
                category="site",
                severity="critical",
                title="Ficheiro de rotas web.php não encontrado",
                description="Não foi possível localizar routes/web.php",
                recommendation="Verificar estrutura do projeto Laravel.",
                reference="N/A"
            ))
            return

        routes_text = routes_file.read_text(encoding="utf-8")
        for route_path, route_name in self.REQUIRED_ROUTES:
            # Procura a rota em formato Laravel (ex: Route::get('/termos')
            pattern = re.compile(rf"Route::\w+\s*\(\s*['\"]{re.escape(route_path)}['\"]", re.IGNORECASE)
            if not pattern.search(routes_text):
                self.findings.append(Finding(
                    category="site",
                    severity="critical",
                    title=f"Rota ausente: {route_path}",
                    description=f"Não existe rota para {route_name} ({route_path}).",
                    recommendation=f"Adicionar Route::get('{route_path}', ...) em routes/web.php com view correspondente.",
                    reference="GDPR Art. 12-13; LGPD Art. 9; CCPA § 1798.130"
                ))

    def review(self) -> list[Finding]:
        self.scan_views()
        self.scan_routes()
        return self.findings


# ───────────────────────────────────────────────
# MOTOR DE REVISÃO DE CÓDIGO
# ───────────────────────────────────────────────
class CodeReviewer:
    """Revisa controllers, models e configuração por conformidade."""

    def __init__(self):
        self.findings: list[Finding] = []

    def scan_controllers(self):
        controllers_dir = APP_DIR / "Http" / "Controllers"
        if not controllers_dir.exists():
            return

        for ctrl_path in controllers_dir.rglob("*.php"):
            text = ctrl_path.read_text(encoding="utf-8")

            # Verificar se há logs de dados pessoais sem mascaramento
            if "Log::" in text or "logger" in text.lower():
                # Procurar log de dados sensíveis
                sensitive_patterns = [
                    (r"Log::\w+\s*\(\s*.*account_number", "account_number em log"),
                    (r"Log::\w+\s*\(\s*.*license_key", "license_key em log"),
                    (r"Log::\w+\s*\(\s*.*email", "email em log"),
                    (r"Log::\w+\s*\(\s*.*ip", "IP em log"),
                ]
                for pattern, desc in sensitive_patterns:
                    if re.search(pattern, text, re.IGNORECASE):
                        self.findings.append(Finding(
                            category="code",
                            severity="medium",
                            title=f"Dados pessoais em logs: {ctrl_path.name}",
                            description=f"Possível log de {desc} sem mascaramento.",
                            recommendation="Mascarar dados pessoais em logs (ex: 'acc_***123') ou usar hashing.",
                            reference="GDPR Art. 32 — segurança do processamento"
                        ))

    def scan_api_routes(self):
        """Verifica rate limiting nas rotas API."""
        api_routes = PROJECT_ROOT / "routes" / "api.php"
        if api_routes.exists():
            text = api_routes.read_text(encoding="utf-8")
            if "throttle" not in text.lower() and "RateLimiter" not in text:
                self.findings.append(Finding(
                    category="code",
                    severity="high",
                    title="Rate limiting ausente nas rotas API",
                    description="Endpoints da API sem middleware de throttling.",
                    recommendation="Adicionar middleware throttle aos endpoints da API (ex: Route::middleware('throttle:10,1')->...).",
                    reference="GDPR Art. 32; OWASP API Security Top 10"
                ))

    def scan_models(self):
        models_dir = APP_DIR / "Models"
        if not models_dir.exists():
            return

        for model_path in models_dir.rglob("*.php"):
            text = model_path.read_text(encoding="utf-8")

            # Verificar soft deletes
            if "SoftDeletes" not in text:
                # Verificar se é um model que deveria ter (User, License, etc.)
                sensitive_models = ["User", "License", "LicenseActivation"]
                if any(sm in model_path.name for sm in sensitive_models):
                    self.findings.append(Finding(
                        category="code",
                        severity="low",
                        title=f"SoftDeletes ausente em {model_path.name}",
                        description=f"O model {model_path.name} não usa SoftDeletes — eliminação é permanente.",
                        recommendation="Considerar SoftDeletes para models com dados pessoais (permite recuperação).",
                        reference="GDPR Art. 17 — direito ao esquecimento requer controlo"
                    ))

    def check_data_export(self):
        """Verifica se existe mecanismo de exportação de dados (portabilidade GDPR)."""
        export_found = False
        for ctrl_path in (APP_DIR / "Http" / "Controllers").rglob("*.php"):
            text = ctrl_path.read_text(encoding="utf-8")
            if "export" in text.lower() or "download" in text.lower():
                if "personal" in text.lower() or "data" in text.lower() or "gdpr" in text.lower():
                    export_found = True
                    break

        if not export_found:
            self.findings.append(Finding(
                category="code",
                severity="high",
                title="Mecanismo de exportação de dados ausente",
                description="Não foi detetado endpoint/controller para exportação de dados pessoais (portabilidade).",
                recommendation="Criar endpoint /api/me/export que devolva todos os dados pessoais do utilizador em JSON.",
                reference="GDPR Art. 20; LGPD Art. 18"
            ))

    def check_middleware_headers(self):
        """Verifica headers de segurança no middleware ou config."""
        # Laravel 11: middleware registrado em bootstrap/app.php
        bootstrap_path = PROJECT_ROOT / "bootstrap" / "app.php"
        middleware_path = APP_DIR / "Http" / "Middleware" / "SecurityHeaders.php"

        has_security_middleware = False
        if bootstrap_path.exists():
            text = bootstrap_path.read_text(encoding="utf-8")
            if "SecurityHeaders" in text:
                has_security_middleware = True

        if middleware_path.exists():
            mw_text = middleware_path.read_text(encoding="utf-8")
            if "X-Frame-Options" in mw_text and "Strict-Transport-Security" in mw_text:
                has_security_middleware = True

        if not has_security_middleware:
            self.findings.append(Finding(
                category="code",
                severity="medium",
                title="Headers de segurança ausentes",
                description="Não foi detetado middleware de headers de segurança (HSTS, CSP, X-Frame, X-Content-Type).",
                recommendation="Criar middleware SecurityHeaders e registar em bootstrap/app.php.",
                reference="GDPR Art. 32 — medidas técnicas de segurança; OWASP"
            ))

    def review(self) -> list[Finding]:
        self.scan_controllers()
        self.scan_api_routes()
        self.scan_models()
        self.check_data_export()
        self.check_middleware_headers()
        return self.findings


# ───────────────────────────────────────────────
# AVALIADOR POR JURISDIÇÃO
# ───────────────────────────────────────────────
class JurisdictionEvaluator:
    """Avalia conformidade por jurisdição com base nos findings."""

    JURISDICTIONS = {
        "GDPR (UE)": {
            "required": ["cookie", "direitos", "bases legais", "retencao", "portabilidade", "termos", "privacidade"],
            "references": ["GDPR Art. 5-7", "Art. 12-14", "Art. 17", "Art. 20", "Art. 32"]
        },
        "LGPD (Brasil)": {
            "required": ["lgpd", "direitos", "bases legais", "retencao", "termos", "privacidade"],
            "references": ["LGPD Art. 7", "Art. 9", "Art. 18", "Art. 46"]
        },
        "CCPA (Califórnia)": {
            "required": ["ccpa", "nao vendemos", "eliminacao", "termos", "privacidade"],
            "references": ["CCPA § 1798.100", "§ 1798.105", "§ 1798.120"]
        },
        "POPIA (África do Sul)": {
            "required": ["popia", "licito", "finalidade", "seguranca", "termos", "privacidade"],
            "references": ["POPIA Sec. 11", "Sec. 19", "Sec. 23"]
        },
        "UK DPA 2018": {
            "required": ["gdpr", "direitos", "termos", "privacidade"],
            "references": ["UK DPA 2018", "UK GDPR"]
        },
        "PIPEDA (Canadá)": {
            "required": ["consentimento", "direitos", "termos", "privacidade"],
            "references": ["PIPEDA Principle 3", "Principle 4.9"]
        },
        "APP (Austrália)": {
            "required": ["direitos", "acesso", "termos", "privacidade"],
            "references": ["Privacy Act 1988 (Cth)", "APP 1", "APP 12"]
        },
        "PDPA (Singapura)": {
            "required": ["consentimento", "direitos", "seguranca", "termos", "privacidade"],
            "references": ["PDPA Part III", "Part IV", "Part V"]
        },
    }

    def __init__(self, all_findings: list[Finding]):
        self.all_findings = all_findings
        self.findings: list[Finding] = []

    def evaluate(self) -> list[Finding]:
        findings_text = " ".join([f.title.lower() + " " + f.description.lower() for f in self.all_findings])

        for jurisdiction, data in self.JURISDICTIONS.items():
            missing = []
            for req in data["required"]:
                if req not in findings_text:
                    # Se não está nos findings, pode ser porque está implementado corretamente
                    # Ou pode ser um gap. Vamos verificar se existe nos documentos.
                    pass

            # Simplificação: se há findings críticos/high na categoria 'document' ou 'site',
            # afeta todas as jurisdições
            critical_count = sum(1 for f in self.all_findings if f.severity in ["critical", "high"])
            if critical_count > 5:
                self.findings.append(Finding(
                    category="jurisdiction",
                    severity="high",
                    title=f"{jurisdiction}: Múltiplos gaps críticos afetam conformidade",
                    description=f"Existem {critical_count} findings críticos/high que impactam a conformidade em {jurisdiction}.",
                    recommendation="Resolver findings críticos de documentos e site antes de lançar.",
                    reference="; ".join(data["references"])
                ))
            elif critical_count > 0:
                self.findings.append(Finding(
                    category="jurisdiction",
                    severity="medium",
                    title=f"{jurisdiction}: Alguns gaps menores",
                    description=f"Existem {critical_count} findings que podem afetar conformidade parcial.",
                    recommendation="Revisar e corrigir findings identificados.",
                    reference="; ".join(data["references"])
                ))

        return self.findings


# ───────────────────────────────────────────────
# GERADOR DE RELATÓRIO
# ───────────────────────────────────────────────
class ReportGenerator:
    def __init__(self, findings: list[Finding]):
        self.findings = findings

    def calculate_scores(self) -> dict[str, ScoreCard]:
        categories = {
            "document": ScoreCard("Documentos Legais", 0, 100),
            "site": ScoreCard("Site / Frontend", 0, 100),
            "code": ScoreCard("Código / Backend", 0, 100),
            "jurisdiction": ScoreCard("Jurisdições", 0, 100),
        }

        for finding in self.findings:
            if finding.category in categories:
                categories[finding.category].findings.append(finding)

        for cat, card in categories.items():
            total_penalty = sum(SEVERITY_WEIGHTS.get(f.severity, 1) for f in card.findings)
            card.score = max(0, card.max_score - total_penalty * 3)

        return categories

    def generate(self) -> str:
        scores = self.calculate_scores()
        overall = sum(s.score for s in scores.values()) // len(scores)

        lines = []
        lines.append("# Relatório de Revisão Legal — EApacksMT5")
        lines.append("")
        lines.append(f"**Data da revisão:** {datetime.now().strftime('%Y-%m-%d %H:%M')}")
        lines.append(f"**Revisor:** Agente Legal Pre-Bar (estudante de direito)")
        lines.append(f"**Score Geral:** {overall}/100")
        lines.append("")
        lines.append("> ⚠️ **Disclaimer:** Este relatório foi gerado por um agente automatizado que simula um estudante de direito no último ano. Não substitui revisão por advogado pleno. Recomenda-se revisão humana antes do lançamento.")
        lines.append("")

        # Executive Summary
        lines.append("---")
        lines.append("")
        lines.append("## 1. Executive Summary")
        lines.append("")
        if overall >= 80:
            lines.append(f"🟢 **Status: APROVADO COM RESERVAS** (Score: {overall}/100)")
        elif overall >= 60:
            lines.append(f"🟡 **Status: REQUER MELHORIAS** (Score: {overall}/100)")
        else:
            lines.append(f"🔴 **Status: NÃO APROVADO** (Score: {overall}/100)")
        lines.append("")

        # Score cards
        lines.append("### Scores por Categoria")
        lines.append("")
        lines.append("| Categoria | Score | Findings |")
        lines.append("|---|---|---|")
        for cat, card in scores.items():
            emoji = "🟢" if card.score >= 80 else "🟡" if card.score >= 60 else "🔴"
            lines.append(f"| {emoji} {card.name} | {card.score}/100 | {len(card.findings)} |")
        lines.append("")

        # Go/No-Go
        critical_count = sum(1 for f in self.findings if f.severity == "critical")
        lines.append("### Decisão Go/No-Go")
        lines.append("")
        if critical_count == 0 and overall >= 70:
            lines.append("✅ **Go** — O site pode ser lançado após resolver findings médios/baixos.")
        elif critical_count == 0 and overall >= 50:
            lines.append("⚠️ **Go Condicional** — Resolver findings high antes do lançamento.")
        else:
            lines.append("❌ **No-Go** — Resolver todos os findings críticos e high antes do lançamento.")
        lines.append("")

        # Findings detalhados
        for severity in ["critical", "high", "medium", "low"]:
            sev_findings = [f for f in self.findings if f.severity == severity]
            if not sev_findings:
                continue

            lines.append("---")
            lines.append("")
            emoji = {"critical": "🔴", "high": "🟠", "medium": "🟡", "low": "🔵"}[severity]
            lines.append(f"## {emoji} Findings {severity.upper()} ({len(sev_findings)})")
            lines.append("")

            for i, f in enumerate(sev_findings, 1):
                lines.append(f"### {i}. {f.title}")
                lines.append("")
                lines.append(f"**Categoria:** {f.category}")
                lines.append(f"**Descrição:** {f.description}")
                lines.append(f"**Recomendação:** {f.recommendation}")
                if f.reference:
                    lines.append(f"**Referência Legal:** {f.reference}")
                if f.file_path:
                    lines.append(f"**Ficheiro:** `{f.file_path}`")
                lines.append("")

        # Checklist pré-lançamento
        lines.append("---")
        lines.append("")
        lines.append("## Checklist Pré-Lançamento")
        lines.append("")
        checklist = [
            ("[ ] Criar página /termos com conteúdo de TERMOS-SERVICO.md", "critical"),
            ("[ ] Criar página /privacidade com conteúdo de PRIVACIDADE.md", "critical"),
            ("[ ] Criar página /appeal com conteúdo de APPEAL.md", "critical"),
            ("[ ] Criar página /reembolso (Refund Policy)", "high"),
            ("[ ] Criar página /cookies (Cookie Policy)", "high"),
            ("[ ] Adicionar links no footer para todas as páginas legais", "critical"),
            ("[ ] Implementar cookie banner com consentimento", "high"),
            ("[ ] Adicionar checkbox de aceitação de termos no registo", "high"),
            ("[ ] Adicionar checkbox de aceitação de termos no checkout", "high"),
            ("[ ] Verificar disclaimer de risco em todas as páginas de produto", "medium"),
            ("[ ] Configurar email suporte@eapacksmt5.com", "high"),
            ("[ ] Criar mecanismo de exportação de dados (GDPR portability)", "high"),
            ("[ ] Adicionar rate limiting aos endpoints da API", "high"),
            ("[ ] Adicionar headers de segurança (HSTS, CSP, X-Frame)", "medium"),
            ("[ ] Criar DPA (Data Processing Agreement)", "medium"),
            ("[ ] Criar EULA separado dos Termos de Serviço", "medium"),
            ("[ ] Verificar registo CNPD/ICP (Portugal)", "medium"),
            ("[ ] Revisão final por advogado pleno", "critical"),
        ]
        for item, sev in checklist:
            emoji = {"critical": "🔴", "high": "🟠", "medium": "🟡", "low": "🔵"}[sev]
            lines.append(f"- {emoji} {item}")
        lines.append("")

        # Estatísticas
        lines.append("---")
        lines.append("")
        lines.append("## Estatísticas")
        lines.append("")
        by_sev = {}
        for f in self.findings:
            by_sev[f.severity] = by_sev.get(f.severity, 0) + 1
        for sev in ["critical", "high", "medium", "low"]:
            lines.append(f"- **{sev.capitalize()}:** {by_sev.get(sev, 0)}")
        lines.append(f"- **Total:** {len(self.findings)}")
        lines.append("")

        return "\n".join(lines)

    def save(self):
        OUTPUT_FILE.parent.mkdir(parents=True, exist_ok=True)
        OUTPUT_FILE.write_text(self.generate(), encoding="utf-8")
        print(f"✅ Relatório guardado em: {OUTPUT_FILE}")


# ───────────────────────────────────────────────
# MAIN
# ───────────────────────────────────────────────
def main():
    print("⚖️  Legal Review Agent — EApacksMT5")
    print("=" * 50)

    if not PROJECT_ROOT.exists():
        print(f"❌ Diretório do projeto não encontrado: {PROJECT_ROOT}")
        sys.exit(1)

    print("📄 Fase 1/4: Revisão de Documentos...")
    doc_reviewer = DocumentReviewer()
    doc_findings = doc_reviewer.review()
    print(f"   {len(doc_findings)} findings")

    print("🌐 Fase 2/4: Revisão de Site...")
    site_reviewer = SiteReviewer()
    site_findings = site_reviewer.review()
    print(f"   {len(site_findings)} findings")

    print("💻 Fase 3/4: Revisão de Código...")
    code_reviewer = CodeReviewer()
    code_findings = code_reviewer.review()
    print(f"   {len(code_findings)} findings")

    print("🌍 Fase 4/4: Avaliação por Jurisdição...")
    all_findings = doc_findings + site_findings + code_findings
    jurisdiction_evaluator = JurisdictionEvaluator(all_findings)
    jurisdiction_findings = jurisdiction_evaluator.evaluate()
    print(f"   {len(jurisdiction_findings)} findings")

    all_findings += jurisdiction_findings

    print("\n📊 Gerando relatório...")
    report = ReportGenerator(all_findings)
    report.save()

    # Summary
    critical = sum(1 for f in all_findings if f.severity == "critical")
    high = sum(1 for f in all_findings if f.severity == "high")
    print(f"\n{'=' * 50}")
    print(f"🔴 Críticos: {critical}")
    print(f"🟠 High:     {high}")
    print(f"🟡 Médios:   {sum(1 for f in all_findings if f.severity == 'medium')}")
    print(f"🔵 Baixos:   {sum(1 for f in all_findings if f.severity == 'low')}")
    print(f"📋 Total:    {len(all_findings)}")

    if critical > 0:
        print(f"\n❌ NÃO APROVADO — Resolver {critical} finding(s) crítico(s) antes do lançamento.")
        sys.exit(1)
    elif high > 3:
        print(f"\n⚠️  GO CONDICIONAL — Resolver {high} findings high antes do lançamento.")
        sys.exit(0)
    else:
        print(f"\n✅ APROVADO COM RESERVAS — Revisar findings médios/baixos.")
        sys.exit(0)


if __name__ == "__main__":
    main()
