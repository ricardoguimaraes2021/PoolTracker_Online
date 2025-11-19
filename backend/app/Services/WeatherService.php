<?php

namespace App\Services;

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../Models/WeatherInfo.php';

use App\Models\WeatherInfo;

class WeatherService
{
    private const LATITUDE = 41.5877;
    private const LONGITUDE = -8.3567;
    private const CACHE_FILE = __DIR__ . '/../../cache/weather_cache.json';

    private $cachedWeather = null;
    private $cacheExpireTime = null;

    public function __construct()
    {
        $this->loadCache();
    }

    /**
     * Carrega o cache do ficheiro
     */
    private function loadCache(): void
    {
        if (file_exists(self::CACHE_FILE)) {
            $data = json_decode(file_get_contents(self::CACHE_FILE), true);
            if ($data && isset($data['expires_at']) && time() < $data['expires_at']) {
                $this->cachedWeather = $data['weather'];
                $this->cacheExpireTime = $data['expires_at'];
            }
        }
    }

    /**
     * Guarda o cache no ficheiro
     */
    private function saveCache(WeatherInfo $weather): void
    {
        $cacheDir = dirname(self::CACHE_FILE);
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        $data = [
            'weather' => $weather->toArray(),
            'expires_at' => time() + WEATHER_CACHE_DURATION,
        ];

        file_put_contents(self::CACHE_FILE, json_encode($data));
        $this->cachedWeather = $weather->toArray();
        $this->cacheExpireTime = $data['expires_at'];
    }

    /**
     * Obtém a meteorologia atual
     */
    public function getCurrentWeather(): ?WeatherInfo
    {
        // Verifica se o cache ainda é válido
        if ($this->cachedWeather !== null && $this->cacheExpireTime !== null && time() < $this->cacheExpireTime) {
            return new WeatherInfo(
                city: $this->cachedWeather['city'],
                temperatureC: $this->cachedWeather['temperatureC'],
                description: $this->cachedWeather['description'],
                windSpeedKmh: $this->cachedWeather['windSpeedKmh'],
                icon: $this->cachedWeather['icon']
            );
        }

        // Faz pedido à API Open-Meteo
        $url = sprintf(
            "https://api.open-meteo.com/v1/forecast?latitude=%.4f&longitude=%.4f&current_weather=true&timezone=auto",
            self::LATITUDE,
            self::LONGITUDE
        );

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'PoolTrackerApp/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            // Se falhar e existir cache, devolve cache
            if ($this->cachedWeather !== null) {
                return new WeatherInfo(
                    city: $this->cachedWeather['city'],
                    temperatureC: $this->cachedWeather['temperatureC'],
                    description: $this->cachedWeather['description'],
                    windSpeedKmh: $this->cachedWeather['windSpeedKmh'],
                    icon: $this->cachedWeather['icon']
                );
            }
            return null;
        }

        $data = json_decode($response, true);

        if (!isset($data['current_weather'])) {
            // Se não tiver dados e existir cache, devolve cache
            if ($this->cachedWeather !== null) {
                return new WeatherInfo(
                    city: $this->cachedWeather['city'],
                    temperatureC: $this->cachedWeather['temperatureC'],
                    description: $this->cachedWeather['description'],
                    windSpeedKmh: $this->cachedWeather['windSpeedKmh'],
                    icon: $this->cachedWeather['icon']
                );
            }
            return null;
        }

        $cw = $data['current_weather'];
        $weather = new WeatherInfo(
            city: "Sobreposta, Braga",
            temperatureC: (float)$cw['temperature'],
            description: $this->mapWeatherCodeToDescription((int)$cw['weathercode']),
            windSpeedKmh: (float)$cw['windspeed'],
            icon: $this->mapWeatherCodeToIcon((int)$cw['weathercode'])
        );

        $this->saveCache($weather);
        return $weather;
    }

    /**
     * Mapeia código meteorológico para descrição
     */
    private function mapWeatherCodeToDescription(int $code): string
    {
        return match ($code) {
            0 => "Céu limpo",
            1 => "Maioritariamente limpo",
            2 => "Parcialmente nublado",
            3 => "Nublado",
            61 => "Chuva fraca",
            63 => "Chuva moderada",
            65 => "Chuva forte",
            80 => "Aguaceiros fracos",
            81 => "Aguaceiros moderados",
            82 => "Aguaceiros fortes",
            default => "Condição desconhecida"
        };
    }

    /**
     * Mapeia código meteorológico para ícone
     */
    private function mapWeatherCodeToIcon(int $code): string
    {
        return match ($code) {
            0 => "sunny",
            1, 2 => "cloudy",
            3 => "overcast",
            61, 63, 65 => "rain",
            80, 81, 82 => "showers",
            default => "unknown"
        };
    }
}

