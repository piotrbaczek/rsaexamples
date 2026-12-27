<?php

namespace piotrbaczek\rsaexamples\Console\MlDsa;

use Override;
use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaAlgorithm;
use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaWrapper;
use piotrbaczek\rsaexamples\MlDsa\KeyGenerator;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class GenerateKey extends Command
{
    protected function configure(): void
    {
        $this->setDescription('Generates ML-DSA Keys');
        $this->addArgument('password', InputArgument::REQUIRED, 'Password for the key');
        $this->addArgument('algo', InputArgument::OPTIONAL, 'Algorithm of ML-DSA Key', MlDsaAlgorithm::MEDIUM->value);
        $this->addArgument('context', InputArgument::OPTIONAL, 'Context', '');
    }

    #[Override] protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $keyGenerator = new KeyGenerator(new MlDsaWrapper());
        $keyGenerator->generate(
            $input->getArgument('algo'),
            $input->getArgument('password'),
            realpath(__DIR__ . '/../../../keys'),
            'private_pqc.pem',
            'public_pqc.pem',
            $input->getArgument('context')
        );

        return Command::SUCCESS;
    }
}
