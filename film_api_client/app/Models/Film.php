<?php

namespace App\Models;

class Film
{
    public int $id;
    public string $title;
    public int $subtitle;
    public string $age_restriction;
    public string $cover_url;
    public string $language;
    public ?int $release_year;
    public ?int $studio_id;
    public string $description;
    public int $star_1;
    public int $star_2;
    public int $star_3;
    public int $star_4;
    public int $star_5;

    public static function fromArray(array $data): self
    {
        $film = new self();
        $film->id = (int) ($data['id'] ?? 0);
        $film->title = $data['title'] ?? '';
        $film->subtitle = (int) ($data['subtitle'] ?? 0);
        $film->age_restriction = $data['age_restriction'] ?? '';
        $film->cover_url = $data['cover_url'] ?? '';
        $film->language = $data['language'] ?? '';
        $film->release_year = isset($data['release_year']) ? (int) $data['release_year'] : null;
        $film->studio_id = isset($data['studio_id']) ? (int) $data['studio_id'] : null;
        $film->description = $data['description'] ?? '';
        $film->star_1 = (int) ($data['star_1'] ?? 0);
        $film->star_2 = (int) ($data['star_2'] ?? 0);
        $film->star_3 = (int) ($data['star_3'] ?? 0);
        $film->star_4 = (int) ($data['star_4'] ?? 0);
        $film->star_5 = (int) ($data['star_5'] ?? 0);
        return $film;
    }

    public function totalRatings(): int
    {
        return $this->star_1 + $this->star_2 + $this->star_3 + $this->star_4 + $this->star_5;
    }

    public function averageRating(): float
    {
        $total = $this->totalRatings();
        if ($total === 0)
            return 0;
        return (1 * $this->star_1 + 2 * $this->star_2 + 3 * $this->star_3 + 4 * $this->star_4 + 5 * $this->star_5) / $total;
    }
}
