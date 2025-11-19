<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/PoolStatus.php';
require_once __DIR__ . '/VisitService.php';

use App\Models\PoolStatus;
use Database;
use PDOException;

class PoolService
{
    private const OPENING_HOURS = [
        1 => "10:00–19:00", // Monday
        2 => "10:00–19:00", // Tuesday
        3 => "10:00–19:00", // Wednesday
        4 => "10:00–19:00", // Thursday
        5 => "10:00–19:00", // Friday
        6 => "09:00–19:00", // Saturday
        0 => "09:00–19:00", // Sunday
    ];

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->initializePoolStatus();
    }

    /**
     * Inicializa o estado da piscina se não existir
     */
    private function initializePoolStatus(): void
    {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM pool_status");
            $result = $stmt->fetch();

            if ($result && $result['count'] == 0) {
                $stmt = $this->db->prepare("
                    INSERT INTO pool_status (current_count, max_capacity, is_open, last_updated, location_name, address, phone)
                    VALUES (0, 120, 1, NOW(), 'Piscina Municipal da Sobreposta', 'R. da Piscina 22, 4715-553 Sobreposta', '253 636 948')
                ");
                $stmt->execute();
            }
        } catch (PDOException $e) {
            // Se a tabela não existir, apenas loga o erro
            // O utilizador deve executar o schema.sql primeiro
            error_log("PoolService initialization error: " . $e->getMessage());
        }
    }

    /**
     * Obtém o horário de hoje
     */
    private function getTodayOpeningHours(): string
    {
        $dayOfWeek = (int)date('w'); // 0 = Sunday, 1 = Monday, etc.
        return self::OPENING_HOURS[$dayOfWeek] ?? "Encerrado";
    }

    /**
     * Obtém o estado atual da piscina
     */
    public function getStatus(): PoolStatus
    {
        $stmt = $this->db->query("SELECT * FROM pool_status LIMIT 1");
        $row = $stmt->fetch();

        if (!$row) {
            // Fallback se não existir
            return new PoolStatus(
                currentCount: 0,
                maxCapacity: 120,
                isOpen: true,
                todayOpeningHours: $this->getTodayOpeningHours()
            );
        }

        return new PoolStatus(
            currentCount: (int)$row['current_count'],
            maxCapacity: (int)$row['max_capacity'],
            isOpen: (bool)$row['is_open'],
            lastUpdated: $row['last_updated'],
            locationName: $row['location_name'],
            address: $row['address'],
            phone: $row['phone'],
            todayOpeningHours: $this->getTodayOpeningHours()
        );
    }

    /**
     * Incrementa o contador (entrada)
     */
    public function enter(): PoolStatus
    {
        $status = $this->getStatus();

        // Não permite entrada se estiver fechada
        if (!$status->isOpen) {
            return $status;
        }

        // Não permite ultrapassar a capacidade
        if ($status->currentCount < $status->maxCapacity) {
            $stmt = $this->db->prepare("
                UPDATE pool_status 
                SET current_count = current_count + 1, last_updated = NOW()
                WHERE current_count < max_capacity AND is_open = 1
            ");
            $stmt->execute();
            
            // Registrar visitante diário
            $visitService = new VisitService();
            $visitService->incrementDailyVisitors();
        }

        return $this->getStatus();
    }

    /**
     * Decrementa o contador (saída)
     */
    public function exit(): PoolStatus
    {
        $stmt = $this->db->prepare("
            UPDATE pool_status 
            SET current_count = GREATEST(0, current_count - 1), last_updated = NOW()
            WHERE current_count > 0
        ");
        $stmt->execute();

        return $this->getStatus();
    }

    /**
     * Define o contador manualmente
     */
    public function setCount(int $value): PoolStatus
    {
        $status = $this->getStatus();
        $value = max(0, min($value, $status->maxCapacity)); // Clamp entre 0 e maxCapacity

        $stmt = $this->db->prepare("
            UPDATE pool_status 
            SET current_count = ?, last_updated = NOW()
        ");
        $stmt->execute([$value]);

        return $this->getStatus();
    }

    /**
     * Define o estado aberto/fechado
     */
    public function setOpenStatus(bool $isOpen): PoolStatus
    {
        $wasOpen = $this->getStatus()->isOpen;
        
        $stmt = $this->db->prepare("
            UPDATE pool_status 
            SET is_open = ?, 
                current_count = CASE WHEN ? = 0 THEN 0 ELSE current_count END,
                last_updated = NOW()
        ");
        $stmt->execute([$isOpen ? 1 : 0, $isOpen ? 1 : 0]);

        // Se está a fechar a piscina, desativar todos os trabalhadores e gerar relatório
        if ($wasOpen && !$isOpen) {
            require_once __DIR__ . '/WorkerService.php';
            $workerService = new \App\Services\WorkerService();
            $workerService->deactivateAllWorkers();
            
            require_once __DIR__ . '/ReportService.php';
            $reportService = new \App\Services\ReportService();
            $reportService->generateDailyReport(date('Y-m-d H:i:s'));
        }

        return $this->getStatus();
    }

    /**
     * Define a capacidade máxima
     */
    public function setCapacity(int $value): PoolStatus
    {
        $value = max(1, $value); // Mínimo 1

        $stmt = $this->db->prepare("
            UPDATE pool_status 
            SET max_capacity = ?,
                current_count = LEAST(current_count, ?),
                last_updated = NOW()
        ");
        $stmt->execute([$value, $value]);

        return $this->getStatus();
    }
}

