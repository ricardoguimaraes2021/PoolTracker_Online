# 🚀 Instruções Rápidas - PoolTracker

## 1️⃣ Build do Frontend

```bash
cd frontend
npm install
npm run build
```

Os ficheiros compilados estarão em `frontend/dist/`

## 2️⃣ Configurar Backend

Editar `backend/config/config.php` com as suas credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'u758421840_pooltracker');
define('DB_USER', 'u758421840_ricardo');
define('DB_PASS', 'Sobreposta2025#');
define('ADMIN_API_KEY', '12345-SEGREDO-POOLTRACKER');
define('CORS_ALLOWED_ORIGINS', 'https://darkslateblue-curlew-572595.hostingersite.com');
```

## 3️⃣ Upload para Servidor

### Frontend:
- Upload de TODOS os ficheiros de `frontend/dist/` para `public_html/`
- **IMPORTANTE:** Upload de `frontend/public_html.htaccess` para `public_html/.htaccess`

### Backend:
- Upload de TODA a pasta `backend/` para `public_html/api/`

## 4️⃣ Base de Dados

Executar `database/schema_extended.sql` no phpMyAdmin.

## 5️⃣ Testar

- Frontend: `https://darkslateblue-curlew-572595.hostingersite.com/`
- API: `https://darkslateblue-curlew-572595.hostingersite.com/api/pool/status`
- Admin: `https://darkslateblue-curlew-572595.hostingersite.com/admin` (PIN: 1234)

---

📖 Para mais detalhes, consulte `DEPLOY.md`

