<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/WaterQuality.php';

use App\Models\WaterQuality;

class WaterQualityService
{
    private $db;

    public function __construct()
    {
        $this->db = \Database::getConnection();
    }

    /**
     * Regista nova medição de qualidade da água
     */
    public function recordMeasurement(string $poolType, float $phLevel, float $temperature, ?string $notes = null): WaterQuality
    {
        $stmt = $this->db->prepare("
            INSERT INTO water_quality (pool_type, ph_level, temperature, notes)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$poolType, $phLevel, $temperature, $notes]);
        
        $id = (int)$this->db->lastInsertId();
        return $this->getMeasurementById($id);
    }

    /**
     * Obtém medição por ID
     */
    public function getMeasurementById(int $id): ?WaterQuality
    {
        $stmt = $this->db->prepare("
            SELECT * FROM water_quality WHERE id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new WaterQuality(
            id: (int)$row['id'],
            poolType: $row['pool_type'],
            phLevel: (float)$row['ph_level'],
            temperature: (float)$row['temperature'],
            measuredAt: $row['measured_at'],
            notes: $row['notes']
        );
    }

    /**
     * Obtém última medição por tipo de piscina
     */
    public function getLastMeasurement(string $poolType): ?WaterQuality
    {
        $stmt = $this->db->prepare("
            SELECT * FROM water_quality
            WHERE pool_type = ?
            ORDER BY measured_at DESC
            LIMIT 1
        ");
        $stmt->execute([$poolType]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new WaterQuality(
            id: (int)$row['id'],
            poolType: $row['pool_type'],
            phLevel: (float)$row['ph_level'],
            temperature: (float)$row['temperature'],
            measuredAt: $row['measured_at'],
            notes: $row['notes']
        );
    }

    /**
     * Obtém últimas medições (ambas as piscinas)
     */
    public function getCurrentMeasurements(): array
    {
        $criancas = $this->getLastMeasurement('criancas');
        $adultos = $this->getLastMeasurement('adultos');
        
        return [
            'criancas' => $criancas ? $criancas->toArray() : null,
            'adultos' => $adultos ? $adultos->toArray() : null
        ];
    }

    /**
     * Obtém medições por período
     */
    public function getMeasurementsByDateRange(string $startDate, string $endDate, ?string $poolType = null): array
    {
        $sql = "
            SELECT * FROM water_quality
            WHERE DATE(measured_at) BETWEEN ? AND ?
        ";
        $params = [$startDate, $endDate];
        
        if ($poolType !== null) {
            $sql .= " AND pool_type = ?";
            $params[] = $poolType;
        }
        
        $sql .= " ORDER BY measured_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = new WaterQuality(
                id: (int)$row['id'],
                poolType: $row['pool_type'],
                phLevel: (float)$row['ph_level'],
                temperature: (float)$row['temperature'],
                measuredAt: $row['measured_at'],
                notes: $row['notes']
            );
        }
        
        return $results;
    }

    /**
     * Obtém estatísticas de qualidade por período
     */
    public function getQualityStats(string $startDate, string $endDate, string $poolType): array
    {
        $stmt = $this->db->prepare("
            SELECT 
                AVG(ph_level) as avg_ph,
                MIN(ph_level) as min_ph,
                MAX(ph_level) as max_ph,
                AVG(temperature) as avg_temp,
                MIN(temperature) as min_temp,
                MAX(temperature) as max_temp,
                COUNT(*) as total_measurements
            FROM water_quality
            WHERE pool_type = ? AND DATE(measured_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$poolType, $startDate, $endDate]);
        $row = $stmt->fetch();
        
        return [
            'avgPh' => $row ? (float)$row['avg_ph'] : 0,
            'minPh' => $row ? (float)$row['min_ph'] : 0,
            'maxPh' => $row ? (float)$row['max_ph'] : 0,
            'avgTemp' => $row ? (float)$row['avg_temp'] : 0,
            'minTemp' => $row ? (float)$row['min_temp'] : 0,
            'maxTemp' => $row ? (float)$row['max_temp'] : 0,
            'totalMeasurements' => $row ? (int)$row['total_measurements'] : 0
        ];
    }
}

