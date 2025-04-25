<?php

namespace App\Application\Movie\DTOs;

class MovieDTO
{
    /**
     * @param string $id
     * @param string $title
     * @param string $description
     * @param string|null $trailer_url
     * @param string|null $poster_url
     * @param string $release_date
     * @param int $duration
     * @param string $language
     * @param string $genre
     * @param float|null $rating
     * @param string $status
     * @param array $cities
     */
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly string $description,
        public readonly ?string $trailer_url,
        public readonly ?string $poster_url,
        public readonly string $release_date,
        public readonly int $duration,
        public readonly string $language,
        public readonly string $genre,
        public readonly ?float $rating,
        public readonly string $status,
        public readonly array $cities = []
    ) {
    }

    /**
     * Create a DTO from model
     *
     * @param mixed $movie
     * @return self
     */
    public static function fromModel($movie): self
    {
        return new self(
            id: $movie->id,
            title: $movie->title,
            description: $movie->description,
            trailer_url: $movie->trailer_url,
            poster_url: $movie->poster_url,
            release_date: $movie->release_date->format('Y-m-d'),
            duration: $movie->duration,
            language: $movie->language,
            genre: $movie->genre,
            rating: $movie->rating,
            status: $movie->status,
            cities: $movie->cities->map(fn($city) => [
                'id' => $city->id,
                'name' => $city->name
            ])->toArray()
        );
    }
}
