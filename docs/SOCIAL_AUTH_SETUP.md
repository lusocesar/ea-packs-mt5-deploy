# Setup — Login Social (Google, Facebook, Apple)

## Visão Geral
O site suporta autenticação via OAuth 2.0 com Google, Facebook e Apple. O utilizador pode fazer login ou registar-se com um clique.

## URLs de Callback
As URLs de callback que deves registar em cada plataforma:

| Provider | URL de Callback |
|---|---|
| Google | `https://eapacksmt5.com/auth/google/callback` |
| Facebook | `https://eapacksmt5.com/auth/facebook/callback` |
| Apple | `https://eapacksmt5.com/auth/apple/callback` |

> **Nota:** Em ambiente local, usa `http://localhost/auth/{provider}/callback`. Lembra-te de que alguns providers (Apple) exigem HTTPS em produção.

---

## 1. Google Cloud Console

1. Acede a [Google Cloud Console](https://console.cloud.google.com/)
2. Cria um novo projeto (ou usa um existente)
3. Vai a **APIs & Services → Credentials**
4. Clica em **Create Credentials → OAuth client ID**
5. Tipo: **Web application**
6. Nome: `EApacksMT5 Web`
7. Authorized redirect URIs: adiciona `https://eapacksmt5.com/auth/google/callback`
8. Clica em **Create**
9. Copia o **Client ID** e **Client Secret**
10. Preenche no `.env`:
    ```
    GOOGLE_CLIENT_ID=seu-client-id.apps.googleusercontent.com
    GOOGLE_CLIENT_SECRET=seu-client-secret
    GOOGLE_REDIRECT_URI=/auth/google/callback
    ```

---

## 2. Facebook Developers

1. Acede a [Facebook Developers](https://developers.facebook.com/)
2. Cria uma nova app → Tipo: **Consumer** ou **None**
3. No painel da app, vai a **Settings → Basic**
4. Adiciona a plataforma **Website** com o URL `https://eapacksmt5.com`
5. Vai a **Facebook Login → Settings**
6. Em **Valid OAuth Redirect URIs**, adiciona:
   - `https://eapacksmt5.com/auth/facebook/callback`
7. Copia o **App ID** e **App Secret**
8. Preenche no `.env`:
    ```
    FACEBOOK_CLIENT_ID=seu-app-id
    FACEBOOK_CLIENT_SECRET=seu-app-secret
    FACEBOOK_REDIRECT_URI=/auth/facebook/callback
    ```

---

## 3. Apple Developer (Sign in with Apple)

> **Requisitos:** Conta de Developer Apple paga ($99/ano).

### 3.1 Criar App ID
1. Acede a [Apple Developer](https://developer.apple.com/)
2. Vai a **Certificates, Identifiers & Profiles**
3. Cria um **Identifiers → App IDs**
4. Descrição: `EApacksMT5`
5. Bundle ID: `com.eapacksmt5.web` (ou outro)
6. Ativa a capability **Sign in with Apple**

### 3.2 Criar Services ID
1. Cria um **Identifiers → Services IDs**
2. Descrição: `EApacksMT5 Web`
3. Identifier: `com.eapacksmt5.web` (deve ser diferente do App ID)
4. Ativa **Sign in with Apple**
5. Configura o domínio: `eapacksmt5.com`
6. Return URLs: `https://eapacksmt5.com/auth/apple/callback`

### 3.3 Criar Chave
1. Vai a **Keys**
2. Cria uma nova chave
3. Nome: `EApacksMT5 Sign In Key`
4. Ativa **Sign in with Apple**
5. Associa ao App ID criado
6. Descarrega a chave `.p8` (só podes fazer isto uma vez!)
7. Copia o **Key ID**

### 3.4 Gerar Client Secret
O Apple exige um **Client Secret** JWT que expira a cada 6 meses. Usa o comando Artisan:

```bash
php artisan apple:generate-secret \
  --team-id=SEU_TEAM_ID \
  --client-id=com.eapacksmt5.web \
  --key-id=SEU_KEY_ID \
  --key-path=/caminho/para/AuthKey_XXXXXX.p8
```

Ou interativamente (sem argumentos):
```bash
php artisan apple:generate-secret
```

O comando gera o JWT e mostra o valor para copiar para o `.env`.

> **Nota:** O JWT expira em 6 meses. Guarda-o num local seguro ou regenera quando necessário.

8. Preenche no `.env`:
    ```
    APPLE_CLIENT_ID=com.eapacksmt5.web
    APPLE_CLIENT_SECRET=eyJ0eXAiOiJKV1QiLi4u  # JWT gerado acima
    APPLE_REDIRECT_URI=/auth/apple/callback
    APPLE_TEAM_ID=SEU_TEAM_ID
    APPLE_KEY_ID=SEU_KEY_ID
    ```

---

## Variáveis de Ambiente

As seguintes variáveis devem estar no `.env`:

```env
# Social Authentication
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=/auth/google/callback

FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT_URI=/auth/facebook/callback

APPLE_CLIENT_ID=
APPLE_CLIENT_SECRET=
APPLE_REDIRECT_URI=/auth/apple/callback
APPLE_TEAM_ID=
APPLE_KEY_ID=
```

---

## Comportamento

### Login/Registo
- O utilizador clica num botão social → é redirecionado para o provider → autoriza → volta para o site.
- Se o email já existir (login tradicional), a conta social é **vinculada** automaticamente.
- Se for novo, uma conta é **criada** com password aleatória e email verificado automaticamente.

### Dados Guardados
- `name`: nome do perfil social (ou fallback do email)
- `email`: email do provider
- `provider`: `google`, `facebook` ou `apple`
- `provider_id`: ID único do provider
- `avatar`: URL da foto de perfil (se disponível)
- `email_verified_at`: marcado como verificado (o provider já verificou)

### Rate Limiting
- Os endpoints sociais têm `throttle:10,1` (10 pedidos/minuto).

---

## Comandos Úteis

```bash
# Verificar status da configuração
php artisan social:status

# Gerar Apple Client Secret JWT
php artisan apple:generate-secret --team-id=XXX --client-id=XXX --key-id=XXX --key-path=/path/to/key.p8

# Deploy completo (composer + migrate + cache)
php artisan deploy:social
```

## Troubleshooting

### "Invalid state" ou CSRF
- Limpa cookies/sessão e tenta novamente.
- Verifica se `SESSION_DRIVER` não está em `array` (usa `database` ou `file`).

### Apple não envia nome
- Apple só envia o nome no **primeiro** login. Se não aparecer, o fallback é o prefixo do email.
- Para testar novamente, revoga o acesso em **Settings → Apple ID → Sign-In & Security → Sign in with Apple**.

### HTTPS em produção
- Apple exige HTTPS obrigatoriamente.
- Define `APP_URL=https://eapacksmt5.com` no `.env`.

### Facebook App em modo de desenvolvimento
- Adiciona o teu email como tester em **Roles → Test Users**.
- Ou publica a app em **Settings → Basic → App Mode → Live**.

### "O login com X não está configurado"
- Significa que `client_id` ou `client_secret` estão vazios no `.env`.
- Corre `php artisan social:status` para ver o que falta.
