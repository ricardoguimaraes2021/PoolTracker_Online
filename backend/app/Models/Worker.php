<?php

namespace App\Models;

class Worker
{
    public int $id;
    public string $workerId;
    public string $name;
    public string $role;
    public bool $isActive;
    public string $createdAt;
    public ?string $updatedAt;

    public function __construct(
        int $id = 0,
        string $workerId = '',
        string $name = '',
        string $role = '',
        bool $isActive = true,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->workerId = $workerId;
        $this->name = $name;
        $this->role = $role;
        $this->isActive = $isActive;
        $this->createdAt = $createdAt ?? date('c');
        $this->updatedAt = $updatedAt;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'workerId' => $this->workerId,
            'name' => $this->name,
            'role' => $this->role,
            'isActive' => $this->isActive,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}

