<?php

namespace App\Infrastructure\Repository;

use App\Domain\Model\School;

class SchoolRepository implements SchoolRepositoryInterface
{
    public function __construct(
        private readonly string $filePath
    ) {}

    /**
     * @return School[]
     * @throws \RuntimeException
     */
    public function getAll(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $schools = [];
        $lines = file($this->filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $data = array_map('trim', explode('|', $line));

            if (count($data) < 4) { //skip invalid lines
                continue;
            }
            $alternatives = array_map('trim', explode(',', $data[1]));
            $alternatives = array_filter($alternatives, fn($alt) => $alt !== '');

            $schools[] = new School(
                officialName: $data[0],
                alternativeNames: $alternatives,
                city: $data[2],
                type: $data[3]
            );
        }

        return $schools;
    }
}