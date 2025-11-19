<?php

namespace App\Models;

class WeatherInfo
{
    public string $city;
    public float $temperatureC;
    public string $description;
    public float $windSpeedKmh;
    public string $icon;

    public function __construct(
        string $city = "Sobreposta, Braga",
        float $temperatureC = 0.0,
        string $description = "",
        float $windSpeedKmh = 0.0,
        string $icon = "unknown"
    ) {
        $this->city = $city;
        $this->temperatureC = $temperatureC;
        $this->description = $description;
        $this->windSpeedKmh = $windSpeedKmh;
        $this->icon = $icon;
    }

    public function toArray(): array
    {
        return [
            'city' => $this->city,
            'temperatureC' => $this->temperatureC,
            'description' => $this->description,
            'windSpeedKmh' => $this->windSpeedKmh,
            'icon' => $this->icon,
        ];
    }
}

