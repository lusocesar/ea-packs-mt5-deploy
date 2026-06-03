# Compilação MQL5 — Decisão de Arquitetura

## Problema

Atualmente o sistema entrega ficheiros `.mq5` + `.mqh` (source code) aos clientes. Qualquer cliente com conhecimento básico de MQL5 pode:
1. Abrir o `.mq5` no MetaEditor
2. Remover ou comentar as chamadas `_v()` e `_c()`
3. Compilar e usar sem licença

**Tempo estimado para bypass: 5 minutos.**

## Soluções

### Opção A: Manter Source Code (Atual)

**Vantagens:**
- Simples de implementar
- Clientes podem personalizar/configurar
- Não requer infraestrutura extra

**Desvantagens:**
- Bypass trivial
- Perda total de controlo após download

**Mitigações já implementadas:**
- Nomes ofuscados (`_v`, `_c`, `_s0` em vez de `ValidateLicense`, `Checkpoint`, `PingServer`)
- Sem comentários óbvios no código injectado
- `ExpertRemove()` + fecho de posições em caso de falha
- Thresholds agressivos de deteção de fraude (2 contas/3 tentativas)

**Veredito:** Adequado para MVP/early stage. Não é seguro para escala.

---

### Opção B: Compilação Server-Side para .ex5 (Recomendado)

**Vantagens:**
- Código compilado — não legível nem editável
- Proteção robusta contra bypass
- Controlo total do ciclo de vida da licença

**Desvantagens:**
- Requer pipeline de compilação
- Não dá para personalizar source
- Custo de infraestrutura

**Implementação possível:**

#### B1. MetaQuotes VPS (MQL5 Cloud)
- Usar a funcionalidade de compilação remota do MetaTrader
- Não é API-friendly, requer automação com AHK/Selenium

#### B2. Serviço Terceiro
- [MQL5 Cloud Protector](https://www.mql5.com/en/market/product/62512) — ofuscação avançada
- [Ex5Protect](https://ex5protect.com) — proteção de .ex5
- Custo: ~€50-200/mês

#### B3. VPS Windows Próprio
- Alugar VPS Windows com MetaTrader 5 instalado
- Script AutoHotkey ou Python (pywinauto) para:
  1. Copiar `.mq5` para o VPS
  2. Abrir MetaEditor
  3. Compilar (F7)
  4. Copiar `.ex5` de volta
- Custo: ~€20-50/mês (VPS Windows)

#### B4. Docker + Wine (Experimental)
- Correr MetaEditor em Linux via Wine
- Não oficialmente suportado, pode ser instável

---

### Opção C: Híbrida (Recomendado para Transição)

1. **Entregar `.ex5`** como ficheiro principal
2. **Entregar `.mq5` sem proteção** como "source para educação" (opcional, watermark)
3. O `.ex5` tem a validação de licença compilada e inacessível

---

## Recomendação

**Fase 1 (Agora):** Manter source com obfuscação + anti-fraude agressivo. O sistema já está bastante reforçado.

**Fase 2 (quando revenue > €2k/mês):** Implementar Opção B3 (VPS Windows + script de compilação automatizado).

**Fase 3 (escala):** Avaliar Opção B2 (serviço especializado) ou construir pipeline próprio.

## Script de Compilação Automatizada (B3 — Rascunho)

```python
# compile_mq5.py — corre no VPS Windows
import shutil, subprocess, os, time

SOURCE_DIR = r"C:\eapacks\incoming"
OUTPUT_DIR = r"C:\eapacks\output"
METAEDITOR = r"C:\Program Files\MetaTrader 5\metaeditor64.exe"

for file in os.listdir(SOURCE_DIR):
    if file.endswith('.mq5'):
        path = os.path.join(SOURCE_DIR, file)
        # Compile via MetaEditor CLI
        subprocess.run([METAEDITOR, "/compile:" + path])
        ex5 = path.replace('.mq5', '.ex5')
        if os.path.exists(ex5):
            shutil.move(ex5, os.path.join(OUTPUT_DIR, os.path.basename(ex5)))
```

MetaEditor CLI: `metaeditor64.exe /compile:file.mq5 /log:log.log`

## Próximos Passos

1. Decidir se queres implementar compilação .ex5 agora ou mais tarde
2. Se sim, posso ajudar a construir o script de compilação e o fluxo no BuildLicense.php
3. Se não, o sistema atual já tem proteção suficiente para lançar
