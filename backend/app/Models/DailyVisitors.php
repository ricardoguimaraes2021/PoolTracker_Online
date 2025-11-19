<?php

namespace App\Models;

class DailyVisitors
{
    public int $id;
    public string $visitDate;
    public int $totalVisitors;
    public string $createdAt;
    public string $updatedAt;

    public function __construct(
        int $id = 0,
        string $visitDate = '',
        int $totalVisitors = 0,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->visitDate = $visitDate;
        $this->totalVisitors = $totalVisitors;
        $this->createdAt = $createdAt ?? date('c');
        $this->updatedAt = $updatedAt ?? date('c');
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'visitDate' => $this->visitDate,
            'totalVisitors' => $this->totalVisitors,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}

