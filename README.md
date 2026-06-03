# EApacksMT5.com

Plataforma de venda de EA packs para MetaTrader 5 com licenciamento, afiliados e anti-fraude.

## Stack

- **Backend:** Laravel 11, PHP 8.4
- **Frontend:** Tailwind CSS, Blade, Vite
- **Database:** SQLite (dev) / PostgreSQL (prod)
- **Auth:** Laravel Breeze + Socialite (Auth0, Google, Facebook, Apple)
- **Payments:** Stripe Checkout
- **Queue:** Database
- **Deploy:** Railway (nixpacks)

## Instalação

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Configuração

### Stripe
```
STRIPE_KEY=pk_live_...
STRIPE_SECRET=sk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

### Email (Resend)
```
MAIL_MAILER=resend
RESEND_KEY=re_...
MAIL_FROM_ADDRESS=suporte@eapacksmt5.com
```

### Social Auth
```
AUTH0_CLIENT_ID=...
AUTH0_CLIENT_SECRET=...
AUTH0_BASE_URL=https://...auth0.com
```

### Admin
```bash
php artisan admin:promote admin@eapacksmt5.com
```

## Deploy

1. Criar projeto no Railway
2. Conectar repo `deploy/v3/`
3. Definir variáveis de ambiente
4. Deploy automático via `nixpacks.toml`

### Cron + Queues (produção)
```bash
# Crontab
* * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1

# Supervisor queue worker
php artisan queue:work --sleep=3 --tries=3 --timeout=90
```

## API de Licenças

| Endpoint | Método | Descrição |
|---|---|---|
| `/api/license/validate` | POST | Validar licença |
| `/api/license/activate` | POST | Ativar licença |
| `/api/license/revoke/{key}` | POST | Revogar licença |
| `/api/license/status/{key}` | GET | Status da licença |

### Respostas ofuscadas
```json
{"s":"v","e":"2027-01-01T00:00:00+00:00","p":"Starter Pack"}
```

- `s`: status (`v`=valid, `i`=invalid, `b`=banned, `r`=revoked, `e`=expired, `x`=error)
- `e`: expires_at
- `p`: product name

## Estrutura

```
app/
  Http/Controllers/
    Admin/          # Painel de administração
    Api/            # API de licenças
    Auth/           # Auth Breeze + Social
  Jobs/             # DetectFraudJob
  Models/           # User, Order, License, Product, Affiliate, Blacklist
  Console/Commands/ # BuildLicense, DetectFraud, PromoteAdmin

resources/views/
  admin/            # Views do painel admin
  auth/             # Login, registro, terms-accept
  landing.blade.php # Landing page
  product.blade.php # Página de produto
  dashboard.blade.php # Dashboard do cliente

storage/app/
  templates/        # EAPacksLicense.mqh (template MQL5)
  compiled/         # EAs compilados por licença
```

## Segurança

- Path traversal protegido no DownloadController
- API key em `/api/license/revoke` e `/status`
- Rate limiting: 10 req/min (validate/activate), 5 req/min (admin)
- Blacklist: conta, broker, IP, email
- Deteção automática de fraude (hourly cron)
- CSP, HSTS, X-Frame-Options, X-Content-Type-Options
- Soft deletes em User, License, LicenseActivation

## Comandos Úteis

```bash
php artisan admin:promote email@exemplo.com
php artisan fraud:detect
php artisan license:list
php artisan queue:work
```

## Licença

Proprietário — EA Packs MT5
