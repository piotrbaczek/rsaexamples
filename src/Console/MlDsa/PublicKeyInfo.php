<?php

namespace piotrbaczek\rsaexamples\Console\MlDsa;

use Override;
use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaWrapper;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use piotrbaczek\rsaexamples\MlDsa\PublicKeyInfo as MlDsaPublicKeyInfo;

class PublicKeyInfo extends Command
{
    #[Override] protected function configure(): void
    {
        $this->setDescription('Displays public key info');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $publicKeyInfo = new MlDsaPublicKeyInfo(new MlDsaWrapper());

        $keysPath = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'keys');

        $publicKeyInfo->loadKey($keysPath . DIRECTORY_SEPARATOR . 'public_pqc.pem');

        $output->writeln('Parameter set: ' . $publicKeyInfo->getParameterSet());
        $output->writeln('');

        $output->writeln('Comment: ' . $publicKeyInfo->getComment());
        $output->writeln('');

        $output->writeln('Hash: ' . $publicKeyInfo->getHash());
        $output->writeln('');

        return Command::SUCCESS;
    }
}
