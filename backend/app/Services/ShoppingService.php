<?php

namespace App\Services;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/ShoppingItem.php';

use App\Models\ShoppingItem;
use PDOException;

class ShoppingService
{
    private $db;

    public function __construct()
    {
        $this->db = \Database::getConnection();
    }

    /**
     * Lista todos os itens da lista de compras
     */
    public function getAllItems(?string $category = null): array
    {
        $sql = "SELECT * FROM shopping_list";
        $params = [];
        
        if ($category) {
            $sql .= " WHERE category = ?";
            $params[] = $category;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = new ShoppingItem(
                id: (int)$row['id'],
                name: $row['name'],
                category: $row['category'],
                createdAt: $row['created_at'],
                updatedAt: $row['updated_at'] ?? null
            );
        }
        
        return $results;
    }

    /**
     * Obtém item por ID
     */
    public function getItemById(int $id): ?ShoppingItem
    {
        $stmt = $this->db->prepare("SELECT * FROM shopping_list WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        return new ShoppingItem(
            id: (int)$row['id'],
            name: $row['name'],
            category: $row['category'],
            createdAt: $row['created_at'],
            updatedAt: $row['updated_at'] ?? null
        );
    }

    /**
     * Cria novo item
     */
    public function createItem(string $name, string $category): ShoppingItem
    {
        $stmt = $this->db->prepare("
            INSERT INTO shopping_list (name, category)
            VALUES (?, ?)
        ");
        $stmt->execute([$name, $category]);
        
        $id = (int)$this->db->lastInsertId();
        return $this->getItemById($id);
    }

    /**
     * Atualiza item
     */
    public function updateItem(int $id, ?string $name = null, ?string $category = null): bool
    {
        $updates = [];
        $params = [];
        
        if ($name !== null) {
            $updates[] = "name = ?";
            $params[] = $name;
        }
        if ($category !== null) {
            $updates[] = "category = ?";
            $params[] = $category;
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $params[] = $id;
        
        $stmt = $this->db->prepare("
            UPDATE shopping_list 
            SET " . implode(', ', $updates) . "
            WHERE id = ?
        ");
        
        return $stmt->execute($params);
    }

    /**
     * Remove item
     */
    public function deleteItem(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM shopping_list WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

