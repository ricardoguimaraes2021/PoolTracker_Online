<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/WaterQualityService.php';

use App\Services\WaterQualityService;

class WaterQualityController
{
    private $waterQualityService;

    public function __construct()
    {
        $this->waterQualityService = new WaterQualityService();
    }

    /**
     * GET /api/water-quality/current - Obtém medições atuais (público)
     */
    public function getCurrent(): void
    {
        $measurements = $this->waterQualityService->getCurrentMeasurements();
        $this->jsonResponse($measurements);
    }

    /**
     * POST /api/water-quality - Regista nova medição
     */
    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['poolType']) || !isset($data['phLevel']) || !isset($data['temperature'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: poolType, phLevel, temperature'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $measurement = $this->waterQualityService->recordMeasurement(
            $data['poolType'],
            (float)$data['phLevel'],
            (float)$data['temperature'],
            $data['notes'] ?? null
        );
        
        $this->jsonResponse($measurement->toArray(), 201);
    }

    /**
     * GET /api/water-quality/stats - Obtém estatísticas
     */
    public function getStats(): void
    {
        $startDate = $_GET['startDate'] ?? date('Y-m-01');
        $endDate = $_GET['endDate'] ?? date('Y-m-d');
        $poolType = $_GET['poolType'] ?? null;
        
        if ($poolType) {
            $stats = $this->waterQualityService->getQualityStats($startDate, $endDate, $poolType);
            $this->jsonResponse($stats);
        } else {
            $statsChildren = $this->waterQualityService->getQualityStats($startDate, $endDate, 'criancas');
            $statsAdults = $this->waterQualityService->getQualityStats($startDate, $endDate, 'adultos');
            
            $this->jsonResponse([
                'criancas' => $statsChildren,
                'adultos' => $statsAdults
            ]);
        }
    }

    /**
     * GET /api/water-quality/history - Histórico de medições
     */
    public function getHistory(): void
    {
        $startDate = $_GET['startDate'] ?? date('Y-m-01');
        $endDate = $_GET['endDate'] ?? date('Y-m-d');
        $poolType = $_GET['poolType'] ?? null;
        
        $measurements = $this->waterQualityService->getMeasurementsByDateRange($startDate, $endDate, $poolType);
        $this->jsonResponse(array_map(fn($m) => $m->toArray(), $measurements));
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

