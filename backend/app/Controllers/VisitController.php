<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/VisitService.php';

use App\Services\VisitService;

class VisitController
{
    private $visitService;

    public function __construct()
    {
        $this->visitService = new VisitService();
    }

    /**
     * GET /api/visits/today - Obtém visitantes de hoje
     */
    public function getToday(): void
    {
        $count = $this->visitService->getTodayVisitors();
        $this->jsonResponse(['count' => $count]);
    }

    /**
     * GET /api/visits/range - Obtém visitantes por período
     */
    public function getRange(): void
    {
        $startDate = $_GET['startDate'] ?? date('Y-m-01');
        $endDate = $_GET['endDate'] ?? date('Y-m-d');
        
        $visitors = $this->visitService->getVisitorsByDateRange($startDate, $endDate);
        $this->jsonResponse(array_map(fn($v) => $v->toArray(), $visitors));
    }

    /**
     * GET /api/visits/month - Obtém visitantes do mês atual
     */
    public function getMonth(): void
    {
        $visitors = $this->visitService->getCurrentMonthVisitors();
        $this->jsonResponse(array_map(fn($v) => $v->toArray(), $visitors));
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

