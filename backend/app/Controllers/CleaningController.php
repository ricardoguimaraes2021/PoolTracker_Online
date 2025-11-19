<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/CleaningService.php';

use App\Services\CleaningService;

class CleaningController
{
    private $cleaningService;

    public function __construct()
    {
        $this->cleaningService = new CleaningService();
    }

    /**
     * GET /api/cleanings/last - Obtém últimas limpezas (público)
     */
    public function getLast(): void
    {
        $cleanings = $this->cleaningService->getLastCleanings();
        $this->jsonResponse($cleanings);
    }

    /**
     * POST /api/cleanings - Regista nova limpeza
     */
    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['cleaningType'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: cleaningType'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $cleaning = $this->cleaningService->recordCleaning(
            $data['cleaningType'],
            $data['notes'] ?? null
        );
        
        $this->jsonResponse($cleaning->toArray(), 201);
    }

    /**
     * GET /api/cleanings/recent - Lista limpezas recentes
     */
    public function getRecent(): void
    {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $cleanings = $this->cleaningService->getRecentCleanings($limit);
        $this->jsonResponse(array_map(fn($c) => $c->toArray(), $cleanings));
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

