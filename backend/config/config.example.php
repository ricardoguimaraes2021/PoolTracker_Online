<?php

// Ficheiro de exemplo de configuração
// Copie este ficheiro para config.php e preencha com os seus dados

// Configurações da aplicação
define('APP_NAME', 'PoolTracker');
define('APP_ENV', 'production'); // ou 'development'

// Configurações da Base de Dados MySQL
// IMPORTANTE: Altere estes valores para os da sua base de dados na Hostinger
// NUNCA commite o ficheiro config.php com credenciais reais!
define('DB_HOST', 'localhost'); // ou o host fornecido pela Hostinger
define('DB_NAME', 'nome_da_sua_base_dados');
define('DB_USER', 'seu_usuario_mysql');
define('DB_PASS', 'sua_senha_mysql');
define('DB_CHARSET', 'utf8mb4');

// Admin API Key (deve ser alterada para uma chave forte em produção)
define('ADMIN_API_KEY', '12345-SEGREDO-POOLTRACKER');

// Configurações CORS
define('CORS_ALLOWED_ORIGINS', '*'); // Em produção, especificar domínios: 'https://seudominio.com,https://www.seudominio.com'

// Configurações de Cache (meteorologia)
define('WEATHER_CACHE_DURATION', 300); // 5 minutos em segundos

// Timezone
date_default_timezone_set('Europe/Lisbon');

// Headers padrão
header('Content-Type: application/json; charset=utf-8');

// CORS Headers
if (APP_ENV === 'development' || CORS_ALLOWED_ORIGINS === '*') {
    header('Access-Control-Allow-Origin: *');
} else {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (in_array($origin, explode(',', CORS_ALLOWED_ORIGINS))) {
        header("Access-Control-Allow-Origin: $origin");
    }
}

header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Admin-Key, Authorization');
header('Access-Control-Max-Age: 86400');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

