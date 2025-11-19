<?php

namespace App\Middleware;

require_once __DIR__ . '/../../config/config.php';

class AdminAuthMiddleware
{
    /**
     * Verifica se o pedido tem a chave admin válida
     */
    public static function check(): bool
    {
        $adminKey = $_SERVER['HTTP_X_ADMIN_KEY'] ?? null;

        if (empty($adminKey) || $adminKey !== ADMIN_API_KEY) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: invalid or missing admin key.'], JSON_UNESCAPED_UNICODE);
            return false;
        }

        return true;
    }
}

