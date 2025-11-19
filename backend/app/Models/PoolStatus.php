<?php

namespace App\Models;

class PoolStatus
{
    public int $currentCount;
    public int $maxCapacity;
    public bool $isOpen;
    public string $lastUpdated;
    public string $locationName;
    public string $address;
    public string $phone;
    public string $todayOpeningHours;

    public function __construct(
        int $currentCount = 0,
        int $maxCapacity = 120,
        bool $isOpen = true,
        ?string $lastUpdated = null,
        string $locationName = "Piscina Municipal da Sobreposta",
        string $address = "R. da Piscina 22, 4715-553 Sobreposta",
        string $phone = "253 636 948",
        string $todayOpeningHours = ""
    ) {
        $this->currentCount = $currentCount;
        $this->maxCapacity = $maxCapacity;
        $this->isOpen = $isOpen;
        $this->lastUpdated = $lastUpdated ?? date('c'); // ISO 8601
        $this->locationName = $locationName;
        $this->address = $address;
        $this->phone = $phone;
        $this->todayOpeningHours = $todayOpeningHours;
    }

    public function toArray(): array
    {
        return [
            'currentCount' => $this->currentCount,
            'maxCapacity' => $this->maxCapacity,
            'isOpen' => $this->isOpen,
            'lastUpdated' => $this->lastUpdated,
            'locationName' => $this->locationName,
            'address' => $this->address,
            'phone' => $this->phone,
            'todayOpeningHours' => $this->todayOpeningHours,
        ];
    }
}

