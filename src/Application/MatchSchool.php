<?php

namespace App\Application;

use App\Application\DTO\SchoolDTO;
use App\Domain\Model\School;
use App\Domain\Service\SchoolFinder;
use App\Infrastructure\Repository\SchoolRepositoryInterface;

readonly class MatchSchool
{
    public function __construct(
        private SchoolFinder $schoolFinder,
        private SchoolRepositoryInterface $repository
    )
    {
    }

    public function execute(string $input): ?SchoolDTO
    {
         $school = $this->schoolFinder->findSchool($input, $this->repository->getAll());

         if($school){
             return new SchoolDTO($school->officialName, $school->city, $school->type);
         }
         return null;
    }
}