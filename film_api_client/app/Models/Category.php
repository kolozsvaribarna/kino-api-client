<?php

namespace App\Models;

class Category
{
    public int $id;
    public string $name;

    public static function fromArray(array $data): self
    {
        $c = new self();
        $c->id = (int) ($data['id'] ?? 0);
        $c->name = $data['name'] ?? '';
        return $c;
    }
}
