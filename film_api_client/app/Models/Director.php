<?php

namespace App\Models;

class Director
{
    public int $id;
    public string $first_name;
    public string $last_name;
    public string $bio;

    public static function fromArray(array $data): self
    {
        $d = new self();
        $d->id = (int) ($data['id'] ?? 0);
        $d->first_name = $data['first_name'] ?? '';
        $d->last_name = $data['last_name'] ?? '';
        $d->bio = $data['bio'] ?? '';
        return $d;
    }

    public function fullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
