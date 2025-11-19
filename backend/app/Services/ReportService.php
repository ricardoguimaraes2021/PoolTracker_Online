<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/DailyReport.php';
require_once __DIR__ . '/WorkerService.php';
require_once __DIR__ . '/WaterQualityService.php';
require_once __DIR__ . '/CleaningService.php';
require_once __DIR__ . '/VisitService.php';

use App\Models\DailyReport;
use Database;

class ReportService
{
    private $db;
    private $workerService;
    private $waterQualityService;
    private $cleaningService;
    private $visitService;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->workerService = new \App\Services\WorkerService();
        $this->waterQualityService = new \App\Services\WaterQualityService();
        $this->cleaningService = new \App\Services\CleaningService();
        $this->visitService = new \App\Services\VisitService();
    }

    /**
     * Gera relatório diário ao fechar a piscina
     */
    public function generateDailyReport(string $closingTime): DailyReport
    {
        $reportDate = date('Y-m-d');
        
        // Obter dados do dia
        $totalVisitors = $this->visitService->getTodayVisitors();
        
        // Obter máxima ocupação do dia (precisa ser calculado do pool_status ou logs)
        $maxOccupancy = $this->getMaxOccupancyToday();
        
        // Obter última qualidade da água
        $waterQualityChildren = $this->waterQualityService->getLastMeasurement('criancas');
        $waterQualityAdults = $this->waterQualityService->getLastMeasurement('adultos');
        
        // Obter trabalhadores ativos
        $activeWorkersCount = $this->workerService->getActiveWorkersCount();
        
        // Obter limpezas do dia
        $cleanings = $this->cleaningService->getRecentCleanings(50);
        $todayCleanings = array_filter($cleanings, function($cleaning) use ($reportDate) {
            return strpos($cleaning->cleanedAt, $reportDate) === 0;
        });
        
        // Inserir relatório
        $stmt = $this->db->prepare("
            INSERT INTO daily_reports (
                report_date, total_visitors, max_occupancy,
                closing_time, water_quality_children, water_quality_adults,
                active_workers_count, cleaning_records
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                total_visitors = VALUES(total_visitors),
                max_occupancy = VALUES(max_occupancy),
                closing_time = VALUES(closing_time),
                water_quality_children = VALUES(water_quality_children),
                water_quality_adults = VALUES(water_quality_adults),
                active_workers_count = VALUES(active_workers_count),
                cleaning_records = VALUES(cleaning_records)
        ");
        
        $stmt->execute([
            $reportDate,
            $totalVisitors,
            $maxOccupancy,
            $closingTime,
            json_encode($waterQualityChildren ? $waterQualityChildren->toArray() : null),
            json_encode($waterQualityAdults ? $waterQualityAdults->toArray() : null),
            json_encode($activeWorkersCount),
            json_encode(array_map(fn($c) => $c->toArray(), $todayCleanings))
        ]);
        
        return $this->getReportByDate($reportDate);
    }

    /**
     * Obtém máxima ocupação de hoje (simplificado - pode ser melhorado)
     */
    private function getMaxOccupancyToday(): int
    {
        // Por agora, retorna a capacidade máxima
        // Em produção, deveria consultar logs de ocupação
        $stmt = $this->db->query("SELECT max_capacity FROM pool_status LIMIT 1");
        $row = $stmt->fetch();
        return $row ? (int)$row['max_capacity'] : 120;
    }

    /**
     * Obtém relatório por data
     */
    public function getReportByDate(string $date): ?DailyReport
    {
        $stmt = $this->db->prepare("
            SELECT * FROM daily_reports WHERE report_date = ?
        ");
        $stmt->execute([$date]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new DailyReport(
            id: (int)$row['id'],
            reportDate: $row['report_date'],
            totalVisitors: (int)$row['total_visitors'],
            maxOccupancy: (int)$row['max_occupancy'],
            avgOccupancy: $row['avg_occupancy'] ? (float)$row['avg_occupancy'] : null,
            openingTime: $row['opening_time'],
            closingTime: $row['closing_time'],
            waterQualityChildren: $row['water_quality_children'] ? json_decode($row['water_quality_children'], true) : null,
            waterQualityAdults: $row['water_quality_adults'] ? json_decode($row['water_quality_adults'], true) : null,
            activeWorkersCount: $row['active_workers_count'] ? json_decode($row['active_workers_count'], true) : null,
            cleaningRecords: $row['cleaning_records'] ? json_decode($row['cleaning_records'], true) : null,
            createdAt: $row['created_at']
        );
    }

    /**
     * Lista relatórios por período
     */
    public function getReportsByDateRange(string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM daily_reports
            WHERE report_date BETWEEN ? AND ?
            ORDER BY report_date DESC
        ");
        $stmt->execute([$startDate, $endDate]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = new DailyReport(
                id: (int)$row['id'],
                reportDate: $row['report_date'],
                totalVisitors: (int)$row['total_visitors'],
                maxOccupancy: (int)$row['max_occupancy'],
                avgOccupancy: $row['avg_occupancy'] ? (float)$row['avg_occupancy'] : null,
                openingTime: $row['opening_time'],
                closingTime: $row['closing_time'],
                waterQualityChildren: $row['water_quality_children'] ? json_decode($row['water_quality_children'], true) : null,
                waterQualityAdults: $row['water_quality_adults'] ? json_decode($row['water_quality_adults'], true) : null,
                activeWorkersCount: $row['active_workers_count'] ? json_decode($row['active_workers_count'], true) : null,
                cleaningRecords: $row['cleaning_records'] ? json_decode($row['cleaning_records'], true) : null,
                createdAt: $row['created_at']
            );
        }
        
        return $results;
    }
}

