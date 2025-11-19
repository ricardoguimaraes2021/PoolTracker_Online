<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/PoolService.php';

use App\Services\PoolService;

class PoolController
{
    private $poolService;

    public function __construct()
    {
        $this->poolService = new PoolService();
    }

    /**
     * GET /api/pool/status
     */
    public function getStatus(): void
    {
        $status = $this->poolService->getStatus();
        $this->jsonResponse($status->toArray());
    }

    /**
     * POST /api/pool/enter
     */
    public function enter(): void
    {
        $status = $this->poolService->enter();
        $this->jsonResponse($status->toArray());
    }

    /**
     * POST /api/pool/exit
     */
    public function exit(): void
    {
        $status = $this->poolService->exit();
        $this->jsonResponse($status->toArray());
    }

    /**
     * PUT /api/pool/setCount?value=X
     */
    public function setCount(): void
    {
        $value = isset($_GET['value']) ? (int)$_GET['value'] : 0;
        $status = $this->poolService->setCount($value);
        $this->jsonResponse($status->toArray());
    }

    /**
     * PUT /api/pool/setCapacity?value=X
     */
    public function setCapacity(): void
    {
        $value = isset($_GET['value']) ? (int)$_GET['value'] : 120;
        $status = $this->poolService->setCapacity($value);
        $this->jsonResponse($status->toArray());
    }

    /**
     * PUT /api/pool/setOpenStatus?isOpen=true/false
     */
    public function setOpenStatus(): void
    {
        $isOpen = isset($_GET['isOpen']) ? filter_var($_GET['isOpen'], FILTER_VALIDATE_BOOLEAN) : true;
        $status = $this->poolService->setOpenStatus($isOpen);
        $this->jsonResponse($status->toArray());
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

