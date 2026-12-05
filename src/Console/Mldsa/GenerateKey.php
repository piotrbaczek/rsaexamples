<?php

namespace piotrbaczek\rsaexamples\Console\Mldsa;

use Override;
use piotrbaczek\rsaexamples\Mldsa\Common\MlDsaAlgorithm;
use piotrbaczek\rsaexamples\Mldsa\Common\MldsaWrapper;
use piotrbaczek\rsaexamples\Mldsa\KeyGenerator;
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
    }

    #[Override] protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $keyGenerator = new KeyGenerator(new MldsaWrapper());
        $keyGenerator->generate(
            $input->getArgument('algo'),
            $input->getArgument('password'),
            realpath(__DIR__ . '/../../../keys'),
            'private_pqc.pem',
            'public_pqc.pem'
        );

        return Command::SUCCESS;
    }
}