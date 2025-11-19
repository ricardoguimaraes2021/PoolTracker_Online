<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/DailyVisitors.php';

use App\Models\DailyVisitors;
use Database;
use PDOException;

class VisitService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Incrementa o contador de visitantes do dia
     */
    public function incrementDailyVisitors(): void
    {
        $today = date('Y-m-d');
        
        $stmt = $this->db->prepare("
            INSERT INTO daily_visitors (visit_date, total_visitors)
            VALUES (?, 1)
            ON DUPLICATE KEY UPDATE 
                total_visitors = total_visitors + 1,
                updated_at = NOW()
        ");
        $stmt->execute([$today]);
    }

    /**
     * Obtém visitantes por período
     */
    public function getVisitorsByDateRange(string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM daily_visitors
            WHERE visit_date BETWEEN ? AND ?
            ORDER BY visit_date ASC
        ");
        $stmt->execute([$startDate, $endDate]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = new DailyVisitors(
                id: (int)$row['id'],
                visitDate: $row['visit_date'],
                totalVisitors: (int)$row['total_visitors'],
                createdAt: $row['created_at'],
                updatedAt: $row['updated_at']
            );
        }
        
        return $results;
    }

    /**
     * Obtém visitantes do mês atual
     */
    public function getCurrentMonthVisitors(): array
    {
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-t');
        return $this->getVisitorsByDateRange($startDate, $endDate);
    }

    /**
     * Obtém total de visitantes de hoje
     */
    public function getTodayVisitors(): int
    {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("
            SELECT total_visitors FROM daily_visitors
            WHERE visit_date = ?
        ");
        $stmt->execute([$today]);
        $row = $stmt->fetch();
        
        return $row ? (int)$row['total_visitors'] : 0;
    }
}

