<?php

namespace App\Models;

class DailyReport
{
    public int $id;
    public string $reportDate;
    public int $totalVisitors;
    public int $maxOccupancy;
    public ?float $avgOccupancy;
    public ?string $openingTime;
    public string $closingTime;
    public ?array $waterQualityChildren;
    public ?array $waterQualityAdults;
    public ?array $activeWorkersCount;
    public ?array $cleaningRecords;
    public string $createdAt;

    public function __construct(
        int $id = 0,
        string $reportDate = '',
        int $totalVisitors = 0,
        int $maxOccupancy = 0,
        ?float $avgOccupancy = null,
        ?string $openingTime = null,
        string $closingTime = '',
        ?array $waterQualityChildren = null,
        ?array $waterQualityAdults = null,
        ?array $activeWorkersCount = null,
        ?array $cleaningRecords = null,
        ?string $createdAt = null
    ) {
        $this->id = $id;
        $this->reportDate = $reportDate;
        $this->totalVisitors = $totalVisitors;
        $this->maxOccupancy = $maxOccupancy;
        $this->avgOccupancy = $avgOccupancy;
        $this->openingTime = $openingTime;
        $this->closingTime = $closingTime;
        $this->waterQualityChildren = $waterQualityChildren;
        $this->waterQualityAdults = $waterQualityAdults;
        $this->activeWorkersCount = $activeWorkersCount;
        $this->cleaningRecords = $cleaningRecords;
        $this->createdAt = $createdAt ?? date('c');
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'reportDate' => $this->reportDate,
            'totalVisitors' => $this->totalVisitors,
            'maxOccupancy' => $this->maxOccupancy,
            'avgOccupancy' => $this->avgOccupancy,
            'openingTime' => $this->openingTime,
            'closingTime' => $this->closingTime,
            'waterQualityChildren' => $this->waterQualityChildren,
            'waterQualityAdults' => $this->waterQualityAdults,
            'activeWorkersCount' => $this->activeWorkersCount,
            'cleaningRecords' => $this->cleaningRecords,
            'createdAt' => $this->createdAt,
        ];
    }
}

