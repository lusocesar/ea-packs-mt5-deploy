# Workflow de Licenciamento e Proteção de EAs

## Objetivo
Distribuir EAs como `.ex5` (compilado) em vez de `.mq5` (fonte), protegido com MTLicense.

---

## Passo a Passo (para cada EA)

### 1. Gerar EA no StrategyQuant X
- StrategyQuant X → Export → MetaTrader 5
- Guarda o `.mq5` na pasta `storage/app/products/{slug}/`

### 2. Abrir no MetaEditor
- Abre o MetaTrader 5 → MetaEditor (F4)
- Ficheiro → Abrir → seleciona o `.mq5`

### 3. Adicionar MTLicense
Certifica-te que tens o `LicenseManager5.mqh` na pasta `MQL5/Include/`.

Adiciona no topo do ficheiro:
```cpp
#include <LicenseManager5.mqh>
```

Adiciona no início do `OnInit()`:
```cpp
int OnInit()
{
    // --- MTLicense Validation ---
    if(!LicenseManager::Check("YOUR_API_KEY", "PRODUCT_ID")) {
        Alert("Licença inválida ou conta MT5 não autorizada. Contacta o suporte.");
        return INIT_FAILED;
    }
    // --- End MTLicense Validation ---
    
    // ... resto do código ...
}
```

### 4. Compilar para .ex5
- Pressiona **F7** (Compilar)
- O MetaEditor gera o `.ex5` na pasta `MQL5/Experts/`
- O `.ex5` é o ficheiro compilado — **o código fonte não é visível**

### 5. Guardar o .ex5 no Laravel
Copia o `.ex5` gerado para:
```
storage/app/products/{slug}/
```

Exemplo:
```
storage/app/products/pack-starter/
  ├── XAUUSD.ex5
  ├── EURUSD.ex5
  └── USDCAD.ex5
```

### 6. Proteção Extra (Opcional)
Para máxima proteção, usa o **MQL5 Cloud Protector**:
1. MetaEditor → Ferramentas → MQL5 Cloud Protector
2. Seleciona o `.ex5`
3. Paga a taxa (~$50-100 por EA)
4. O `.ex5` fica ofuscado — praticamente impossível de reverter

---

## O que o Cliente Recebe

| Ficheiro | Tipo | Protegido? |
|----------|------|-----------|
| `XAUUSD.ex5` | Compilado | ✅ Código não visível |
| `README.txt` | Texto | ℹ️ Instruções |
| `Setfile.set` | Configuração | ℹ️ Parâmetros ajustáveis |

---

## Configuração no Laravel

### 1. Definir API Key do MTLicense
Edita `.env`:
```env
MTLICENSE_API_KEY=sk_live_xxxxxxxxxxxx
```

### 2. Associar Product IDs
Para cada produto, define o `mtlicense_product_id`:
```sql
UPDATE products SET mtlicense_product_id = 'prod_abc123' WHERE slug = 'pack-starter';
```

Ou via Tinker:
```bash
php artisan tinker
>>> App\Models\Product::where('slug', 'pack-starter')->update(['mtlicense_product_id' => 'prod_abc123']);
```

### 3. Criar licença no MTLicense dashboard
- Vai a mtlicense.com
- Cria produto
- Copia o Product ID
- Cola no Laravel (passo 2)

---

## Fluxo do Cliente

1. Compra pack no site
2. Gera licença no dashboard
3. Associa conta MT5
4. Faz download do `.ex5`
5. Coloca na pasta `MQL5/Experts/` do MT5
6. Arrasta para o gráfico
7. EA valida automaticamente com MTLicense

---

## Segurança

| Ameaça | Proteção |
|--------|----------|
| Ver código fonte | ✅ `.ex5` — código não visível |
| Partilhar ficheiro | ⚠️ Só funciona na conta MT5 autorizada |
| Engenharia reversa | ⚠️ Difícil com `.ex5`, impossível com Cloud Protector |
| Revogação | ✅ Pela dashboard MTLicense |

---

## Notas Importantes

- **Nunca distribuas `.mq5`** se quiseres proteger o código
- Os **inputs (`input` variables)** no `.ex5` são sempre ajustáveis pelo utilizador no MT5
- O **MagicNumber** é visível no `.ex5` — não é segredo
- Guarda sempre o `.mq5` original num local seguro (tu, não o cliente)
