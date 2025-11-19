<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/WeatherService.php';

use App\Services\WeatherService;

class WeatherController
{
    private $weatherService;

    public function __construct()
    {
        $this->weatherService = new WeatherService();
    }

    /**
     * GET /api/weather/current
     */
    public function getCurrentWeather(): void
    {
        $weather = $this->weatherService->getCurrentWeather();

        if ($weather === null) {
            http_response_code(503);
            echo json_encode(['error' => 'Falha ao obter dados meteorológicos.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->jsonResponse($weather->toArray());
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

