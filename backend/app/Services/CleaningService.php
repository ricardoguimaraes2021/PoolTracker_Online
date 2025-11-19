<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Cleaning.php';

use App\Models\Cleaning;
use Database;

class CleaningService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Regista uma nova limpeza
     */
    public function recordCleaning(string $cleaningType, ?string $notes = null): Cleaning
    {
        $stmt = $this->db->prepare("
            INSERT INTO cleanings (cleaning_type, notes)
            VALUES (?, ?)
        ");
        $stmt->execute([$cleaningType, $notes]);
        
        $id = (int)$this->db->lastInsertId();
        return $this->getCleaningById($id);
    }

    /**
     * Obtém limpeza por ID
     */
    public function getCleaningById(int $id): ?Cleaning
    {
        $stmt = $this->db->prepare("
            SELECT * FROM cleanings WHERE id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new Cleaning(
            id: (int)$row['id'],
            cleaningType: $row['cleaning_type'],
            cleanedAt: $row['cleaned_at'],
            notes: $row['notes']
        );
    }

    /**
     * Obtém última limpeza por tipo
     */
    public function getLastCleaning(string $cleaningType): ?Cleaning
    {
        $stmt = $this->db->prepare("
            SELECT * FROM cleanings
            WHERE cleaning_type = ?
            ORDER BY cleaned_at DESC
            LIMIT 1
        ");
        $stmt->execute([$cleaningType]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new Cleaning(
            id: (int)$row['id'],
            cleaningType: $row['cleaning_type'],
            cleanedAt: $row['cleaned_at'],
            notes: $row['notes']
        );
    }

    /**
     * Obtém últimas limpezas (balneários e WC)
     */
    public function getLastCleanings(): array
    {
        $balnearios = $this->getLastCleaning('balnearios');
        $wc = $this->getLastCleaning('wc');
        
        return [
            'balnearios' => $balnearios ? $balnearios->toArray() : null,
            'wc' => $wc ? $wc->toArray() : null
        ];
    }

    /**
     * Lista limpezas recentes
     */
    public function getRecentCleanings(int $limit = 10): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM cleanings
            ORDER BY cleaned_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = new Cleaning(
                id: (int)$row['id'],
                cleaningType: $row['cleaning_type'],
                cleanedAt: $row['cleaned_at'],
                notes: $row['notes']
            );
        }
        
        return $results;
    }
}

