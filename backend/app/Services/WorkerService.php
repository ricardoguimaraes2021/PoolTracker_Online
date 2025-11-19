<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Worker.php';

use App\Models\Worker;
use PDOException;

class WorkerService
{
    private $db;

    public function __construct()
    {
        $this->db = \Database::getConnection();
    }

    /**
     * Gera um ID único para trabalhador
     */
    private function generateWorkerId(): string
    {
        // Busca o último ID numérico e incrementa
        $stmt = $this->db->query("SELECT MAX(CAST(SUBSTRING(worker_id, 2) AS UNSIGNED)) as max_id FROM workers WHERE worker_id REGEXP '^W[0-9]+$'");
        $row = $stmt->fetch();
        $nextId = ($row && $row['max_id']) ? (int)$row['max_id'] + 1 : 1;
        return 'W' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Cria um novo trabalhador
     */
    public function createWorker(?string $workerId, string $name, string $role): Worker
    {
        // Se não fornecido, gera automaticamente
        if (empty($workerId)) {
            $workerId = $this->generateWorkerId();
        }
        
        $stmt = $this->db->prepare("
            INSERT INTO workers (worker_id, name, role)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$workerId, $name, $role]);
        
        return $this->getWorkerByWorkerId($workerId);
    }

    /**
     * Obtém trabalhador por worker_id
     */
    public function getWorkerByWorkerId(string $workerId): ?Worker
    {
        $stmt = $this->db->prepare("
            SELECT * FROM workers WHERE worker_id = ?
        ");
        $stmt->execute([$workerId]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new Worker(
            id: (int)$row['id'],
            workerId: $row['worker_id'],
            name: $row['name'],
            role: $row['role'],
            isActive: (bool)$row['is_active'],
            createdAt: $row['created_at'],
            updatedAt: $row['updated_at']
        );
    }

    /**
     * Verifica se trabalhador está em turno ativo
     */
    public function isWorkerOnShift(string $workerId): bool
    {
        $stmt = $this->db->prepare("
            SELECT id FROM active_workers
            WHERE worker_id = ? AND end_time IS NULL
        ");
        $stmt->execute([$workerId]);
        return (bool)$stmt->fetch();
    }

    /**
     * Lista todos os trabalhadores com informação de turno
     */
    public function getAllWorkers(bool $activeOnly = false): array
    {
        $sql = "SELECT w.*, 
                CASE WHEN aw.id IS NOT NULL AND aw.end_time IS NULL THEN 1 ELSE 0 END as on_shift
                FROM workers w
                LEFT JOIN active_workers aw ON w.worker_id = aw.worker_id AND aw.end_time IS NULL";
        if ($activeOnly) {
            $sql .= " WHERE w.is_active = 1";
        }
        $sql .= " ORDER BY w.name ASC";
        
        $stmt = $this->db->query($sql);
        $results = [];
        
        while ($row = $stmt->fetch()) {
            $worker = new Worker(
                id: (int)$row['id'],
                workerId: $row['worker_id'],
                name: $row['name'],
                role: $row['role'],
                isActive: (bool)$row['is_active'],
                createdAt: $row['created_at'],
                updatedAt: $row['updated_at']
            );
            
            // Adiciona informação de turno ao array
            $workerArray = $worker->toArray();
            $workerArray['onShift'] = (bool)$row['on_shift'];
            $results[] = $workerArray;
        }
        
        return $results;
    }

    /**
     * Atualiza trabalhador
     */
    public function updateWorker(string $workerId, ?string $name = null, ?string $role = null, ?bool $isActive = null): bool
    {
        $updates = [];
        $params = [];
        
        if ($name !== null) {
            $updates[] = "name = ?";
            $params[] = $name;
        }
        if ($role !== null) {
            $updates[] = "role = ?";
            $params[] = $role;
        }
        if ($isActive !== null) {
            $updates[] = "is_active = ?";
            $params[] = $isActive ? 1 : 0;
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $updates[] = "updated_at = NOW()";
        $params[] = $workerId;
        
        $stmt = $this->db->prepare("
            UPDATE workers SET " . implode(', ', $updates) . "
            WHERE worker_id = ?
        ");
        
        return $stmt->execute($params);
    }

    /**
     * Remove trabalhador (soft delete)
     */
    public function deleteWorker(string $workerId): bool
    {
        return $this->updateWorker($workerId, isActive: false);
    }

    /**
     * Determina o tipo de turno baseado na hora atual
     * Manhã: 9h-14h, Tarde: 14h-19h
     */
    private function determineShiftType(): string
    {
        $hour = (int)date('H');
        return ($hour >= 9 && $hour < 14) ? 'manha' : 'tarde';
    }

    /**
     * Marca trabalhador como ativo no turno
     */
    public function setWorkerActive(string $workerId, string $role): bool
    {
        // Verifica se já está ativo
        $stmt = $this->db->prepare("
            SELECT id FROM active_workers
            WHERE worker_id = ? AND end_time IS NULL
        ");
        $stmt->execute([$workerId]);
        
        if ($stmt->fetch()) {
            return true; // Já está ativo
        }
        
        // Determina o tipo de turno baseado na hora
        $shiftType = $this->determineShiftType();
        
        $stmt = $this->db->prepare("
            INSERT INTO active_workers (worker_id, role, shift_type)
            VALUES (?, ?, ?)
        ");
        
        return $stmt->execute([$workerId, $role, $shiftType]);
    }

    /**
     * Marca trabalhador como inativo (fim de turno)
     */
    public function setWorkerInactive(string $workerId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE active_workers
            SET end_time = NOW()
            WHERE worker_id = ? AND end_time IS NULL
        ");
        
        return $stmt->execute([$workerId]);
    }

    /**
     * Desativa todos os trabalhadores ativos (quando a piscina fecha)
     */
    public function deactivateAllWorkers(): int
    {
        $stmt = $this->db->prepare("
            UPDATE active_workers
            SET end_time = NOW()
            WHERE end_time IS NULL
        ");
        $stmt->execute();
        
        return $stmt->rowCount();
    }

    /**
     * Obtém contagem de trabalhadores ativos por função
     */
    public function getActiveWorkersCount(): array
    {
        $stmt = $this->db->query("
            SELECT role, COUNT(*) as count
            FROM active_workers
            WHERE end_time IS NULL
            GROUP BY role
        ");
        
        $counts = [
            'nadador_salvador' => 0,
            'vigilante' => 0,
            'bar' => 0,
            'bilheteira' => 0
        ];
        
        while ($row = $stmt->fetch()) {
            $counts[$row['role']] = (int)$row['count'];
        }
        
        return $counts;
    }

    /**
     * Obtém lista de trabalhadores ativos
     */
    public function getActiveWorkers(): array
    {
        $stmt = $this->db->query("
            SELECT aw.*, w.name
            FROM active_workers aw
            JOIN workers w ON aw.worker_id = w.worker_id
            WHERE aw.end_time IS NULL
            ORDER BY aw.role, w.name
        ");
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = [
                'workerId' => $row['worker_id'],
                'name' => $row['name'],
                'role' => $row['role'],
                'shiftType' => $row['shift_type'] ?? null,
                'startTime' => $row['start_time']
            ];
        }
        
        return $results;
    }

    /**
     * Obtém contagem de turnos por trabalhador num período
     */
    public function getShiftCounts(string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare("
            SELECT 
                w.worker_id,
                w.name,
                w.role,
                aw.shift_type,
                COUNT(*) as turn_count
            FROM active_workers aw
            JOIN workers w ON aw.worker_id = w.worker_id
            WHERE DATE(aw.start_time) BETWEEN ? AND ?
            AND aw.end_time IS NOT NULL
            GROUP BY w.worker_id, w.name, w.role, aw.shift_type
            ORDER BY w.name, aw.shift_type
        ");
        $stmt->execute([$startDate, $endDate]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $workerId = $row['worker_id'];
            if (!isset($results[$workerId])) {
                $results[$workerId] = [
                    'workerId' => $workerId,
                    'name' => $row['name'],
                    'role' => $row['role'],
                    'manha' => 0,
                    'tarde' => 0,
                    'total' => 0
                ];
            }
            
            $shiftType = $row['shift_type'] ?? 'tarde';
            $count = (int)$row['turn_count'];
            $results[$workerId][$shiftType] = $count;
            $results[$workerId]['total'] += $count;
        }
        
        return array_values($results);
    }

    /**
     * Obtém histórico de turnos de um trabalhador
     */
    public function getWorkerShifts(string $workerId, string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare("
            SELECT 
                aw.*,
                w.name,
                w.role as worker_role
            FROM active_workers aw
            JOIN workers w ON aw.worker_id = w.worker_id
            WHERE aw.worker_id = ?
            AND DATE(aw.start_time) BETWEEN ? AND ?
            AND aw.end_time IS NOT NULL
            ORDER BY aw.start_time DESC
        ");
        $stmt->execute([$workerId, $startDate, $endDate]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = [
                'id' => (int)$row['id'],
                'workerId' => $row['worker_id'],
                'name' => $row['name'],
                'role' => $row['role'],
                'shiftType' => $row['shift_type'] ?? null,
                'startTime' => $row['start_time'],
                'endTime' => $row['end_time']
            ];
        }
        
        return $results;
    }
}

