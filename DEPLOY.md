# 📤 Guia de Deploy - PoolTracker

## Pré-requisitos

- Conta Hostinger com acesso FTP
- Base de dados MySQL criada
- Node.js instalado (para build do frontend)

## Passo 1: Preparar o Frontend

### 1.1 Instalar Dependências

```bash
cd frontend
npm install
```

### 1.2 Configurar Variáveis de Ambiente

Criar ficheiro `frontend/.env`:

```env
VITE_API_URL=https://darkslateblue-curlew-572595.hostingersite.com
VITE_ADMIN_PIN=1234
VITE_ADMIN_API_KEY=12345-SEGREDO-POOLTRACKER
```

### 1.3 Build do Frontend

```bash
npm run build
```

Os ficheiros compilados estarão em `frontend/dist/`

## Passo 2: Configurar o Backend

### 2.1 Editar Configuração

Editar `backend/config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'u758421840_pooltracker');
define('DB_USER', 'u758421840_ricardo');
define('DB_PASS', 'Sobreposta2025#');
define('ADMIN_API_KEY', '12345-SEGREDO-POOLTRACKER');
define('CORS_ALLOWED_ORIGINS', 'https://darkslateblue-curlew-572595.hostingersite.com');
```

## Passo 3: Upload para o Servidor

### 3.1 Estrutura no Servidor

```
public_html/
├── index.html          ← De frontend/dist/index.html
├── assets/            ← De frontend/dist/assets/
├── .htaccess          ← De frontend/public_html/.htaccess (se existir)
└── api/               ← Toda a pasta backend/
    ├── index.php
    ├── .htaccess
    ├── config/
    ├── app/
    └── cache/
```

### 3.2 Upload via FileZilla ou File Manager

**Frontend:**
1. Fazer upload de TODOS os ficheiros de `frontend/dist/` para `public_html/`
2. **IMPORTANTE:** Fazer upload do ficheiro `frontend/public_html.htaccess` para `public_html/.htaccess`
   - Este ficheiro é essencial para o React Router funcionar corretamente
   - Permite que rotas como `/admin` funcionem corretamente

**Backend:**
1. Fazer upload de TODA a pasta `backend/` para `public_html/api/`
2. Verificar que a estrutura está correta:
   - `public_html/api/index.php`
   - `public_html/api/.htaccess`
   - `public_html/api/config/config.php`
   - `public_html/api/app/Controllers/`
   - `public_html/api/app/Services/`
   - `public_html/api/app/Models/`
   - `public_html/api/app/Middleware/`
   - `public_html/api/cache/`

### 3.3 Permissões

- Ficheiros: 644
- Pastas: 755
- `cache/`: 755 (precisa de escrita)

## Passo 4: Base de Dados

### 4.1 Executar Schema

1. Aceder ao phpMyAdmin no painel Hostinger
2. Selecionar a base de dados `u758421840_pooltracker`
3. Ir ao separador "SQL"
4. Copiar e executar o conteúdo de `database/schema_extended.sql`

### 4.2 Verificar Tabelas

Deve criar as seguintes tabelas:
- `pool_status`
- `daily_visitors`
- `workers`
- `active_workers`
- `cleanings`
- `water_quality`
- `daily_reports`

## Passo 5: Testar

### 5.1 Testar API

Aceder a: `https://darkslateblue-curlew-572595.hostingersite.com/api/test-structure.php`

Deve mostrar todos os ficheiros como encontrados.

### 5.2 Testar Rota Pública

Aceder a: `https://darkslateblue-curlew-572595.hostingersite.com/api/pool/status`

Deve retornar JSON com o estado da piscina.

### 5.3 Testar Frontend

Aceder a: `https://darkslateblue-curlew-572595.hostingersite.com/`

Deve carregar a página pública.

### 5.4 Testar Painel Admin

Aceder a: `https://darkslateblue-curlew-572595.hostingersite.com/admin`

PIN padrão: `1234`

## 🔧 Troubleshooting

### Erro 404 na API

- Verificar se o `.htaccess` está em `public_html/api/.htaccess`
- Verificar se o `RewriteEngine` está ativado no Apache

### Erro 500 na API

- Verificar logs de erro do PHP no painel Hostinger
- Verificar se `config.php` tem as credenciais corretas
- Verificar se todos os ficheiros PHP foram enviados

### Erro de Base de Dados

- Verificar credenciais em `config.php`
- Verificar se a base de dados existe
- Verificar se o utilizador tem permissões

### Frontend não carrega

- Verificar se os ficheiros de `dist/` foram enviados
- Verificar se o `.htaccess` está correto
- Verificar console do browser para erros

## 📝 Notas Importantes

1. **Não fazer upload de `config.php` com credenciais reais para Git**
2. **Manter `config.example.php` como template**
3. **O `cache/` precisa de permissões de escrita**
4. **Testar sempre após cada alteração**

## 🔐 Segurança

- Alterar `ADMIN_API_KEY` e `ADMIN_PIN` para valores seguros
- Não expor credenciais da base de dados
- Manter ficheiros sensíveis fora do Git

