<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/ReportService.php';

use App\Services\ReportService;

class ReportController
{
    private $reportService;

    public function __construct()
    {
        $this->reportService = new ReportService();
    }

    /**
     * GET /api/reports/today - Obtém relatório de hoje
     */
    public function getToday(): void
    {
        $date = date('Y-m-d');
        $report = $this->reportService->getReportByDate($date);
        
        if ($report) {
            $this->jsonResponse($report->toArray());
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Report not found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    /**
     * GET /api/reports/range - Obtém relatórios por período
     */
    public function getRange(): void
    {
        $startDate = $_GET['startDate'] ?? date('Y-m-01');
        $endDate = $_GET['endDate'] ?? date('Y-m-d');
        
        $reports = $this->reportService->getReportsByDateRange($startDate, $endDate);
        $this->jsonResponse(array_map(fn($r) => $r->toArray(), $reports));
    }

    /**
     * POST /api/reports/generate - Gera relatório diário
     */
    public function generate(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $closingTime = $data['closingTime'] ?? date('Y-m-d H:i:s');
        
        $report = $this->reportService->generateDailyReport($closingTime);
        $this->jsonResponse($report->toArray(), 201);
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

