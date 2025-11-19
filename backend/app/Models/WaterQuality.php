<?php

namespace App\Models;

class WaterQuality
{
    public int $id;
    public string $poolType; // 'criancas' ou 'adultos'
    public float $phLevel;
    public float $temperature;
    public string $measuredAt;
    public ?string $notes;

    public function __construct(
        int $id = 0,
        string $poolType = '',
        float $phLevel = 0.0,
        float $temperature = 0.0,
        ?string $measuredAt = null,
        ?string $notes = null
    ) {
        $this->id = $id;
        $this->poolType = $poolType;
        $this->phLevel = $phLevel;
        $this->temperature = $temperature;
        $this->measuredAt = $measuredAt ?? date('c');
        $this->notes = $notes;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'poolType' => $this->poolType,
            'phLevel' => $this->phLevel,
            'temperature' => $this->temperature,
            'measuredAt' => $this->measuredAt,
            'notes' => $this->notes,
        ];
    }
}

