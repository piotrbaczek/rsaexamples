<?php

namespace piotrbaczek\rsaexamples\Console\Mldsa;

use Override;
use piotrbaczek\rsaexamples\Mldsa\KeyGenerator;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class GenerateKey extends Command
{
    #[Override] protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $keyGenerator = new KeyGenerator();
        $keyGenerator->generate();

        return Command::SUCCESS;
    }
}