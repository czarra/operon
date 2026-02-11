<?php


namespace App\Domain\Model;

readonly class School
{
    public function __construct(
        public string $officialName,
        public array  $alternativeNames,
        public string $city,
        public string $type
    )
    {
    }

    /**
     * @return string[]
     */
    public function getAllNames(): array
    {
        return array_merge([$this->officialName], $this->alternativeNames);
    }
}