<?php

// Carregar configurações
// Tenta primeiro caminho relativo (quando tudo está em api/)
$configPath = __DIR__ . '/config/config.php';
$dbPath = __DIR__ . '/config/database.php';

// Se não encontrar, tenta caminho um nível acima (estrutura original)
if (!file_exists($configPath)) {
    $configPath = __DIR__ . '/../config/config.php';
    $dbPath = __DIR__ . '/../config/database.php';
}

require_once $configPath;
require_once $dbPath;

// Autoload simples para classes
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    
    // Tenta primeiro caminho relativo (quando tudo está em api/)
    $baseDir = __DIR__ . '/app/';
    
    // Se não encontrar, tenta caminho um nível acima
    if (!is_dir($baseDir)) {
        $baseDir = __DIR__ . '/../app/';
    }
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Obter método e path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/');

// Remover o base path se existir (ex: /pooltracker/api/...)
$basePath = '/api';
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

// Rotas públicas (não precisam de autenticação)
$publicRoutes = [
    'GET:/pool/status',
    'GET:/weather/current',
    'GET:/water-quality/current',
    'GET:/cleanings/last',
    'GET:/workers/active',
];

// Função para fazer match de rotas com parâmetros
function matchRoute($pattern, $path) {
    $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $pattern);
    $pattern = '#^' . $pattern . '$#';
    return preg_match($pattern, $path, $matches) ? array_slice($matches, 1) : false;
}

// Verificar se é rota pública
$routeKey = $method . ':' . $path;
$isPublicRoute = in_array($routeKey, $publicRoutes);

// Verificar rotas públicas com padrões
if (!$isPublicRoute) {
    foreach ($publicRoutes as $publicRoute) {
        if (strpos($publicRoute, '{') !== false) {
            $routeParts = explode(':', $publicRoute, 2);
            if ($routeParts[0] === $method && matchRoute($routeParts[1], $path) !== false) {
                $isPublicRoute = true;
                break;
            }
        }
    }
}

// Aplicar middleware de autenticação para rotas protegidas
if (!$isPublicRoute) {
    // Tenta primeiro caminho relativo, depois um nível acima
    $middlewarePath = __DIR__ . '/app/Middleware/AdminAuthMiddleware.php';
    if (!file_exists($middlewarePath)) {
        $middlewarePath = __DIR__ . '/../app/Middleware/AdminAuthMiddleware.php';
    }
    require_once $middlewarePath;
    if (!\App\Middleware\AdminAuthMiddleware::check()) {
        exit; // Já enviou resposta 401
    }
}

// Roteamento
try {
    switch ($routeKey) {
        case 'GET:/pool/status':
            $controller = new \App\Controllers\PoolController();
            $controller->getStatus();
            break;

        case 'POST:/pool/enter':
            $controller = new \App\Controllers\PoolController();
            $controller->enter();
            break;

        case 'POST:/pool/exit':
            $controller = new \App\Controllers\PoolController();
            $controller->exit();
            break;

        case 'PUT:/pool/setCount':
            $controller = new \App\Controllers\PoolController();
            $controller->setCount();
            break;

        case 'PUT:/pool/setCapacity':
            $controller = new \App\Controllers\PoolController();
            $controller->setCapacity();
            break;

        case 'PUT:/pool/setOpenStatus':
            $controller = new \App\Controllers\PoolController();
            $controller->setOpenStatus();
            break;

        case 'GET:/weather/current':
            $controller = new \App\Controllers\WeatherController();
            $controller->getCurrentWeather();
            break;

        // Workers
        case 'GET:/workers':
            $controller = new \App\Controllers\WorkerController();
            $controller->index();
            break;
        case 'POST:/workers':
            $controller = new \App\Controllers\WorkerController();
            $controller->create();
            break;
        case 'GET:/workers/active':
            $controller = new \App\Controllers\WorkerController();
            $controller->getActive();
            break;
        case 'GET:/workers/shift-stats':
            $controller = new \App\Controllers\WorkerController();
            $controller->getShiftStats();
            break;

        // Water Quality
        case 'GET:/water-quality/current':
            $controller = new \App\Controllers\WaterQualityController();
            $controller->getCurrent();
            break;
        case 'POST:/water-quality':
            $controller = new \App\Controllers\WaterQualityController();
            $controller->create();
            break;
        case 'GET:/water-quality/stats':
            $controller = new \App\Controllers\WaterQualityController();
            $controller->getStats();
            break;
        case 'GET:/water-quality/history':
            $controller = new \App\Controllers\WaterQualityController();
            $controller->getHistory();
            break;

        // Cleanings
        case 'GET:/cleanings/last':
            $controller = new \App\Controllers\CleaningController();
            $controller->getLast();
            break;
        case 'POST:/cleanings':
            $controller = new \App\Controllers\CleaningController();
            $controller->create();
            break;
        case 'GET:/cleanings/recent':
            $controller = new \App\Controllers\CleaningController();
            $controller->getRecent();
            break;

        // Visits
        case 'GET:/visits/today':
            $controller = new \App\Controllers\VisitController();
            $controller->getToday();
            break;
        case 'GET:/visits/range':
            $controller = new \App\Controllers\VisitController();
            $controller->getRange();
            break;
        case 'GET:/visits/month':
            $controller = new \App\Controllers\VisitController();
            $controller->getMonth();
            break;

        // Reports
        case 'GET:/reports/today':
            $controller = new \App\Controllers\ReportController();
            $controller->getToday();
            break;
        case 'GET:/reports/range':
            $controller = new \App\Controllers\ReportController();
            $controller->getRange();
            break;
        case 'POST:/reports/generate':
            $controller = new \App\Controllers\ReportController();
            $controller->generate();
            break;

        // Shopping List
        case 'GET:/shopping':
            $controller = new \App\Controllers\ShoppingController();
            $controller->index();
            break;
        case 'POST:/shopping':
            $controller = new \App\Controllers\ShoppingController();
            $controller->create();
            break;

        default:
            // Rotas com parâmetros
            if (preg_match('#^PUT:/workers/([^/]+)$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\WorkerController();
                $controller->update($matches[1]);
                break;
            }
            if (preg_match('#^DELETE:/workers/([^/]+)$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\WorkerController();
                $controller->delete($matches[1]);
                break;
            }
            if (preg_match('#^POST:/workers/([^/]+)/activate$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\WorkerController();
                $controller->activate($matches[1]);
                break;
            }
            if (preg_match('#^POST:/workers/([^/]+)/deactivate$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\WorkerController();
                $controller->deactivate($matches[1]);
                break;
            }
            if (preg_match('#^GET:/workers/([^/]+)/shifts$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\WorkerController();
                $controller->getWorkerShifts($matches[1]);
                break;
            }
            if (preg_match('#^GET:/shopping/(\d+)$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\ShoppingController();
                $controller->show((int)$matches[1]);
                break;
            }
            if (preg_match('#^PUT:/shopping/(\d+)$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\ShoppingController();
                $controller->update((int)$matches[1]);
                break;
            }
            if (preg_match('#^DELETE:/shopping/(\d+)$#', $routeKey, $matches)) {
                $controller = new \App\Controllers\ShoppingController();
                $controller->delete((int)$matches[1]);
                break;
            }
            
            // Rota não encontrada
            http_response_code(404);
            echo json_encode(['error' => 'Route not found', 'path' => $path, 'routeKey' => $routeKey], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error'], JSON_UNESCAPED_UNICODE);
}

