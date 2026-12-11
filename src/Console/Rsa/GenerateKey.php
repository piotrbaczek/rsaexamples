<?php

namespace piotrbaczek\rsaexamples\Console\Rsa;

use Override;
use piotrbaczek\rsaexamples\Rsa\Common\RsaWrapper;
use piotrbaczek\rsaexamples\Rsa\KeyGenerator;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class GenerateKey extends Command
{
    protected function configure(): void
    {
        $this->setDescription('Generates Keys');
        $this->addArgument('length', InputArgument::REQUIRED, 'Length of RSA Key');
        $this->addArgument('password', InputArgument::REQUIRED, 'Password for the key');
    }

    #[Override] protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $keyGenerator = new KeyGenerator(new RsaWrapper());

        $directory = dirname(__DIR__, 3) . '/keys';

        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }

        $keyGenerator->generate(
            $input->getArgument('length'),
            $input->getArgument('password'),
            $directory,
            'private.pem',
            'public.pem'
        );

        return Command::SUCCESS;
    }
}
