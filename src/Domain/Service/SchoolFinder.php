<?php

namespace App\Domain\Service;

use App\Domain\Model\School;

readonly class SchoolFinder
{
    public function __construct(
        private int $maxDistance,

    ) {}

    /**
     * @param $schools School[]
     */
    public function findSchool(string $userInput, array $schools): ?School
    {
        $normalizedInput = $this->normalize($userInput);

        $bestMatch = null;
        $lowestDistance = 999;

        foreach ($schools as $school) {
            foreach ($school->getAllNames() as $name) {
                $normalizedName = $this->normalize($name);

                if ($normalizedInput === $normalizedName) {
                    return $school;
                }

                if (str_contains($normalizedName, $normalizedInput) || str_contains($normalizedInput, $normalizedName)) {
                    $distance = 1;
                } else {
                    $distance = levenshtein($normalizedInput, $normalizedName);
                }

                if ($distance < $lowestDistance) {
                    $lowestDistance = $distance;
                    $bestMatch = $school;
                }
            }
        }

        if ($bestMatch && $lowestDistance <= $this->maxDistance) {
            return $bestMatch;
        }

        return null;
    }

    private function normalize(string $input): string
    {
        return mb_strtolower(trim($input));
    }
}