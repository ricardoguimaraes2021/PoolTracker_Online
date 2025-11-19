<?php

namespace App\Models;

class ShoppingItem
{
    public int $id;
    public string $name;
    public string $category; // 'bar', 'limpeza', 'qualidade'
    public string $createdAt;
    public ?string $updatedAt;

    public function __construct(
        int $id,
        string $name,
        string $category,
        string $createdAt,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->category = $category;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt
        ];
    }
}

