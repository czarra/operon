<?php

namespace App\UI\Command;

use App\Application\MatchSchool;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:find-school',
    description: 'Matches the school name entered by the user to the school database.'
)]

class FindSchoolCommand extends Command
{
    public function __construct(
        private readonly MatchSchool $matchSchool
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('school', InputArgument::REQUIRED, 'School name - min 3 characters');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $userInput = $input->getArgument('school');

        if(mb_strlen($userInput) < 3) {
            $io->error('School name must be at least 3 characters long.');
            return Command::FAILURE;
        }

        $io->text('Looking for schools: ' . $userInput);

        $school = $this->matchSchool->execute($userInput);

        if ($school) {
            $io->success('School');
            $io->table(
                ['Name', 'City', 'Type'],
                [[
                    $school->officialName,
                    $school->city,
                    $school->type
                ]]
            );

            return Command::SUCCESS;
        }

        $io->warning('Not found');
        return Command::FAILURE;
    }
}