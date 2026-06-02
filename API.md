# API de Licenças — EApacksMT5

Base URL: `https://eapacksmt5.com/api`

## Autenticação

- Endpoints públicos: `validate`, `activate` — rate limit 10 req/min
- Endpoints admin: `revoke`, `status` — requerem API key + rate limit 5 req/min

---

## POST /license/validate

Valida uma licença contra uma conta MT5 e produto.

### Request
```json
{
  "license_key": "EAP-XXXXXXXXXXXXXXXX",
  "account_number": "12345",
  "broker_server": "ICMarketsSC-Demo",
  "product_id": "1"
}
```

### Response (sucesso)
```json
{
  "s": "v",
  "e": "2027-01-01T00:00:00+00:00",
  "p": "Starter Pack"
}
```

### Response (erro)
```json
{
  "s": "i",
  "m": "Conta MT5 não autorizada para esta licença"
}
```

### Códigos de status (`s`)

| Código | Significado | Ação do EA |
|---|---|---|
| `v` | Válido | Continuar trading |
| `i` | Inválido | Parar trading |
| `b` | Banido | Parar trading + alerta |
| `r` | Revogado | Parar trading (grace: 7 dias) |
| `e` | Expirado | Parar trading |
| `x` | Erro de parâmetros | Manter estado atual |

---

## POST /license/activate

Ativa uma licença numa conta MT5 pela primeira vez.

### Request
```json
{
  "license_key": "EAP-XXXXXXXXXXXXXXXX",
  "account_number": "12345"
}
```

### Response
```json
{
  "s": "v",
  "m": "Licença ativada com sucesso"
}
```

---

## POST /license/revoke/{licenseKey}

**Admin only.** Revoga uma licença.

Headers:
```
Authorization: Bearer {MTLICENSE_API_KEY}
```

### Response
```json
{
  "s": "v",
  "m": "Licença revogada com sucesso"
}
```

---

## GET /license/status/{licenseKey}

**Admin only.** Consulta o estado de uma licença.

Headers:
```
Authorization: Bearer {MTLICENSE_API_KEY}
```

### Response
```json
{
  "k": "EAP-XXXXXXXXXXXXXXXX",
  "a": true,
  "e": false,
  "n": ["12345"],
  "p": "Starter Pack"
}
```

| Campo | Significado |
|---|---|
| `k` | License key |
| `a` | Ativa |
| `e` | Expirada |
| `n` | Contas autorizadas |
| `p` | Produto |

---

## Integração MQL5

```mql5
#include <EAPacksLicense.mqh>

int OnInit()
{
   if(!_v()) return INIT_FAILED;
   return INIT_SUCCEEDED;
}

void OnTick()
{
   _c();
   // ... lógica do EA
}
```

### Fluxo de validação
1. `OnInit()` → `_v()` valida offline (conta/broker) + online (ping ao servidor)
2. `OnTick()` → `_c()` verifica a cada 5000 ticks se a licença ainda é válida
3. Se falhar: `ExpertRemove()` + fechar posições abertas
