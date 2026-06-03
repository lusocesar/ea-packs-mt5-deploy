# Guia Completo de Deploy — EApacksMT5.com

## 1. Pré-requisitos

Antes de começar, precisas de:
- Conta [GitHub](https://github.com)
- Conta [Railway](https://railway.app) (login com GitHub)
- Domínio próprio (ex: `eapacksmt5.com`) — recomendado [Porkbun](https://porkbun.com) ou [Cloudflare Registrar](https://www.cloudflare.com/products/registrar/)

---

## 2. Configurar Serviços Externos

### 2.1 Stripe (Pagamentos)

1. Vai a [stripe.com](https://stripe.com) → Criar conta
2. Ativar conta (verificar email, preencher dados do negócio)
3. Dashboard → Developers → API keys
4. Copiar **Publishable key** (`pk_live_...`) → `STRIPE_KEY`
5. Copiar **Secret key** (`sk_live_...`) → `STRIPE_SECRET`
6. Developers → Webhooks → Add endpoint
   - Endpoint URL: `https://eapacksmt5.com/stripe/webhook`
   - Events: `checkout.session.completed`
   - Copiar **Signing secret** (`whsec_...`) → `STRIPE_WEBHOOK_SECRET`

### 2.2 Resend (Email)

1. Vai a [resend.com](https://resend.com) → Criar conta
2. Add domain → `eapacksmt5.com` → seguir instruções de DNS
3. API Keys → Create API Key → `Sending access`
4. Copiar key (`re_...`) → `RESEND_KEY`
5. `MAIL_MAILER=resend` no `.env`

### 2.3 Auth0 (Social Login)

1. Vai a [auth0.com](https://auth0.com) → Criar conta
2. Applications → Create Application → "Regular Web Application"
3. Settings:
   - Allowed Callback URLs: `https://eapacksmt5.com/pt/auth/auth0/callback,https://eapacksmt5.com/en/auth/auth0/callback`
   - Allowed Logout URLs: `https://eapacksmt5.com`
   - Allowed Web Origins: `https://eapacksmt5.com`
4. Copiar **Domain** → `AUTH0_BASE_URL` (com `https://`)
5. Copiar **Client ID** → `AUTH0_CLIENT_ID`
6. Copiar **Client Secret** → `AUTH0_CLIENT_SECRET`

### 2.4 Google / Facebook / Apple (Opcional)

Se quiseres login direto (sem Auth0):
- **Google**: [Google Cloud Console](https://console.cloud.google.com) → APIs & Services → Credentials → OAuth 2.0 Client IDs
- **Facebook**: [Meta for Developers](https://developers.facebook.com) → Create App → Facebook Login
- **Apple**: [Apple Developer](https://developer.apple.com) → Certificates, Identifiers & Profiles → Services IDs

### 2.5 Domínio

1. Comprar domínio (ex: `eapacksmt5.com`)
2. Cloudflare (recomendado):
   - Adicionar site ao Cloudflare
   - Copiar nameservers para o registrar
   - Criar registo A → apontar para o IP do Railway (obtido após deploy)
   - Ativar "Always Use HTTPS"

---

## 3. Preparar Repo de Deploy

```bash
cd ~/Desktop/Progetos/projeto-mt5

# Sincronizar deploy/v3/ com código atual
rm -rf deploy/v3/app deploy/v3/bootstrap deploy/v3/config deploy/v3/database deploy/v3/lang deploy/v3/public deploy/v3/resources deploy/v3/routes deploy/v3/tests deploy/v3/composer.json deploy/v3/composer.lock deploy/v3/package.json deploy/v3/package-lock.json deploy/v3/postcss.config.js deploy/v3/tailwind.config.js deploy/v3/vite.config.js

cp -r v3/app v3/bootstrap v3/config v3/database v3/lang v3/public v3/resources v3/routes v3/tests deploy/v3/
cp v3/composer.json v3/composer.lock v3/package.json v3/package-lock.json v3/postcss.config.js v3/tailwind.config.js v3/vite.config.js deploy/v3/
cp v3/.env.example deploy/v3/
cp v3/README.md deploy/v3/
cp v3/DEPLOY-GUIDE.md deploy/v3/

cd deploy/v3
git add -A
git commit -m "Deploy: admin panel, terms acceptance, download tracking, tests, docs"
git push origin main
```

---

## 4. Deploy no Railway

### 4.1 Criar Projeto

1. Railway Dashboard → New Project → Deploy from GitHub repo
2. Seleciona `lusocesar/ea-packs-mt5-deploy` (ou o teu repo)
3. Aguarda build (nixpacks.toml faz o resto)

### 4.2 Variáveis de Ambiente

Vai a Variables no projeto Railway e adiciona TODAS as vars do `.env.example` com valores reais:

**Obrigatórias:**
```
APP_KEY=<gerar com: php artisan key:generate --show>
APP_URL=https://eapacksmt5.com
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=sqlite

STRIPE_KEY=pk_live_...
STRIPE_SECRET=sk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...

MAIL_MAILER=resend
RESEND_KEY=re_...
MAIL_FROM_ADDRESS=suporte@eapacksmt5.com

AUTH0_CLIENT_ID=...
AUTH0_CLIENT_SECRET=...
AUTH0_BASE_URL=https://...auth0.com
```

**Gerar APP_KEY:**
```bash
php artisan key:generate --show
# Copiar o valor (base64:...)
```

### 4.3 Configurar Domínio

1. Railway → Settings → Domains → Generate Domain (ou Custom Domain)
2. Se usar domínio próprio:
   - Railway mostra um CNAME target
   - No Cloudflare/DNS: criar CNAME `www` → target Railway
   - Criar redirect A `@` → `www`

### 4.4 Atualizar Webhook Stripe

Depois de ter o domínio real:
1. Stripe Dashboard → Webhooks → Editar endpoint
2. Atualizar URL para `https://eapacksmt5.com/stripe/webhook`

---

## 5. Cron + Queue Worker

Railway não corre cron nativamente. Solução recomendada:

### Opção A: Railway Cron Job (Mais simples)

1. Railway Dashboard → Cron Jobs
2. Criar job:
   - Schedule: `0 * * * *` (hourly)
   - Command: `php artisan schedule:run`
3. Criar outro job:
   - Schedule: `* * * * *` (every minute)
   - Command: `php artisan queue:work --sleep=3 --tries=3 --timeout=90 --max-jobs=1000`

### Opção B: Worker como serviço separado

Criar um segundo serviço no Railway com o mesmo repo mas comando diferente:
- Service name: `worker`
- Start command: `php artisan queue:work --sleep=3 --tries=3 --timeout=90`

---

## 6. Pós-Deploy

```bash
# Promover-te a admin (via Railway CLI ou dashboard)
railway run -- php artisan admin:promote teu-email@exemplo.com

# Ou localmente (se DB for partilhado)
railway login
railway link
railway run -- php artisan admin:promote teu-email@exemplo.com
```

---

## 7. Checklist Final

- [ ] Stripe webhook configurado com URL de produção
- [ ] Resend domain verificado
- [ ] Auth0 callback URLs atualizadas
- [ ] Domínio aponta para Railway
- [ ] SSL ativo (Railway/Cloudflare)
- [ ] `APP_KEY` definido
- [ ] `APP_DEBUG=false`
- [ ] Admin user promovido
- [ ] Cron job ativo (schedule:run hourly)
- [ ] Queue worker ativo
- [ ] Testar compra (Stripe test mode primeiro)
- [ ] Testar login social
- [ ] Testar download
- [ ] Testar admin `/admin`
