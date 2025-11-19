<?php

namespace App\Models;

class Cleaning
{
    public int $id;
    public string $cleaningType; // 'balnearios' ou 'wc'
    public string $cleanedAt;
    public ?string $notes;

    public function __construct(
        int $id = 0,
        string $cleaningType = '',
        ?string $cleanedAt = null,
        ?string $notes = null
    ) {
        $this->id = $id;
        $this->cleaningType = $cleaningType;
        $this->cleanedAt = $cleanedAt ?? date('c');
        $this->notes = $notes;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'cleaningType' => $this->cleaningType,
            'cleanedAt' => $this->cleanedAt,
            'notes' => $this->notes,
        ];
    }
}

