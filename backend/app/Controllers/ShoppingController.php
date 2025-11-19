<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/ShoppingService.php';

use App\Services\ShoppingService;

class ShoppingController
{
    private $shoppingService;

    public function __construct()
    {
        $this->shoppingService = new ShoppingService();
    }

    /**
     * GET /api/shopping - Lista todos os itens
     */
    public function index(): void
    {
        $category = $_GET['category'] ?? null;
        $items = $this->shoppingService->getAllItems($category);
        
        $itemsArray = array_map(function($item) {
            return $item->toArray();
        }, $items);
        
        $this->jsonResponse($itemsArray);
    }

    /**
     * GET /api/shopping/{id} - Obtém item por ID
     */
    public function show(int $id): void
    {
        $item = $this->shoppingService->getItemById($id);
        
        if (!$item) {
            http_response_code(404);
            echo json_encode(['error' => 'Item not found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->jsonResponse($item->toArray());
    }

    /**
     * POST /api/shopping - Cria novo item
     */
    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['name']) || !isset($data['category'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: name, category'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $validCategories = ['bar', 'limpeza', 'qualidade'];
        if (!in_array($data['category'], $validCategories)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid category. Must be: bar, limpeza, qualidade'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $item = $this->shoppingService->createItem($data['name'], $data['category']);
        $this->jsonResponse($item->toArray(), 201);
    }

    /**
     * PUT /api/shopping/{id} - Atualiza item
     */
    public function update(int $id): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['category'])) {
            $validCategories = ['bar', 'limpeza', 'qualidade'];
            if (!in_array($data['category'], $validCategories)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid category. Must be: bar, limpeza, qualidade'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
        
        $success = $this->shoppingService->updateItem(
            $id,
            $data['name'] ?? null,
            $data['category'] ?? null
        );
        
        if ($success) {
            $item = $this->shoppingService->getItemById($id);
            $this->jsonResponse($item->toArray());
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Item not found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    /**
     * DELETE /api/shopping/{id} - Remove item
     */
    public function delete(int $id): void
    {
        $success = $this->shoppingService->deleteItem($id);
        
        if ($success) {
            $this->jsonResponse(['message' => 'Item deleted'], 200);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Item not found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

