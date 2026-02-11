<?php

namespace App\Application\DTO;

readonly class SchoolDTO
{
    public function __construct(
        public string $officialName,
        public string $city,
        public string $type
    )
    {
    }

}