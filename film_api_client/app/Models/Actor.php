<?php

namespace App\Models;

class Actor
{
    public int $id;
    public string $first_name;
    public string $last_name;
    public string $bio;

    public static function fromArray(array $data): self
    {
        $s = new self();
        $s->id = (int) ($data['id'] ?? 0);
        $s->first_name = $data['first_name'] ?? '';
        $s->last_name = $data['last_name'] ?? '';
        $s->bio = $data['bio'] ?? '';
        return $s;
    }
}
