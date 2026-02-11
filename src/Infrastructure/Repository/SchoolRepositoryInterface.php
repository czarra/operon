<?php

namespace App\Infrastructure\Repository;

use App\Domain\Model\School;

interface SchoolRepositoryInterface
{
    /**
     * @return School[]
     */
    public function getAll(): array;
}