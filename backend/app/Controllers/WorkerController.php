<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/WorkerService.php';

use App\Services\WorkerService;

class WorkerController
{
    private $workerService;

    public function __construct()
    {
        $this->workerService = new WorkerService();
    }

    /**
     * GET /api/workers - Lista todos os trabalhadores
     */
    public function index(): void
    {
        $activeOnly = isset($_GET['activeOnly']) ? filter_var($_GET['activeOnly'], FILTER_VALIDATE_BOOLEAN) : false;
        $workers = $this->workerService->getAllWorkers($activeOnly);
        // getAllWorkers já retorna arrays com onShift
        $this->jsonResponse($workers);
    }

    /**
     * POST /api/workers - Cria novo trabalhador
     */
    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // workerId é opcional - será gerado automaticamente se não fornecido
        if (!isset($data['name']) || !isset($data['role'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: name, role'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $worker = $this->workerService->createWorker(
            $data['workerId'] ?? null, // Opcional
            $data['name'],
            $data['role']
        );
        
        $this->jsonResponse($worker->toArray(), 201);
    }

    /**
     * PUT /api/workers/{workerId} - Atualiza trabalhador
     */
    public function update(string $workerId): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $success = $this->workerService->updateWorker(
            $workerId,
            $data['name'] ?? null,
            $data['role'] ?? null,
            isset($data['isActive']) ? (bool)$data['isActive'] : null
        );
        
        if ($success) {
            $worker = $this->workerService->getWorkerByWorkerId($workerId);
            $this->jsonResponse($worker->toArray());
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Worker not found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    /**
     * DELETE /api/workers/{workerId} - Remove trabalhador
     */
    public function delete(string $workerId): void
    {
        $success = $this->workerService->deleteWorker($workerId);
        
        if ($success) {
            $this->jsonResponse(['message' => 'Worker deleted'], 200);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Worker not found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    /**
     * GET /api/workers/active - Obtém trabalhadores ativos
     */
    public function getActive(): void
    {
        $counts = $this->workerService->getActiveWorkersCount();
        $workers = $this->workerService->getActiveWorkers();
        
        $this->jsonResponse([
            'counts' => $counts,
            'workers' => $workers
        ]);
    }

    /**
     * POST /api/workers/{workerId}/activate - Marca trabalhador como ativo
     */
    public function activate(string $workerId): void
    {
        // Verificar se a piscina está aberta
        require_once __DIR__ . '/../Services/PoolService.php';
        $poolService = new \App\Services\PoolService();
        $poolStatus = $poolService->getStatus();
        
        if (!$poolStatus || !$poolStatus->isOpen) {
            http_response_code(400);
            echo json_encode(['error' => 'A piscina deve estar aberta para iniciar turno'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $role = $data['role'] ?? null;
        
        if (!$role) {
            http_response_code(400);
            echo json_encode(['error' => 'Role is required'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $success = $this->workerService->setWorkerActive($workerId, $role);
        
        if ($success) {
            $this->jsonResponse(['success' => true, 'message' => 'Turno iniciado com sucesso']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Não foi possível iniciar o turno'], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * POST /api/workers/{workerId}/deactivate - Marca trabalhador como inativo
     */
    public function deactivate(string $workerId): void
    {
        $success = $this->workerService->setWorkerInactive($workerId);
        
        if ($success) {
            $this->jsonResponse(['success' => true, 'message' => 'Turno finalizado com sucesso']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Não foi possível finalizar o turno'], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * GET /api/workers/shift-stats - Obtém estatísticas de turnos
     */
    public function getShiftStats(): void
    {
        $startDate = $_GET['startDate'] ?? date('Y-m-01'); // Primeiro dia do mês atual
        $endDate = $_GET['endDate'] ?? date('Y-m-t'); // Último dia do mês atual
        
        $stats = $this->workerService->getShiftCounts($startDate, $endDate);
        $this->jsonResponse($stats);
    }

    /**
     * GET /api/workers/{workerId}/shifts - Obtém histórico de turnos de um trabalhador
     */
    public function getWorkerShifts(string $workerId): void
    {
        $startDate = $_GET['startDate'] ?? date('Y-m-01');
        $endDate = $_GET['endDate'] ?? date('Y-m-t');
        
        $shifts = $this->workerService->getWorkerShifts($workerId, $startDate, $endDate);
        $this->jsonResponse($shifts);
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

