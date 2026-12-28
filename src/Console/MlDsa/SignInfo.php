<?php

namespace piotrbaczek\rsaexamples\Console\MlDsa;

use Override;
use phpseclib4\Math\BigInteger;
use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaWrapper;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use piotrbaczek\rsaexamples\MlDsa\SignInfo as MlDsaSigner;

class SignInfo extends Command
{
    #[Override] protected function configure(): void
    {
        $this->setDescription('signs using ML-DSA');
        $this->addArgument('password', InputArgument::REQUIRED, 'password');
        $this->addArgument('ciphertext', InputArgument::REQUIRED, 'ciphertext');
        parent::configure();
    }

    #[Override] protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $mlDsaWrapper = new MlDsaWrapper();

        $path = realpath(__DIR__ . '/../../../keys') . DIRECTORY_SEPARATOR . 'private_pqc.pem';

        $privateContents = file_get_contents($path);

        $privateKeyWrapper = $mlDsaWrapper->loadPrivateKey($privateContents, $input->getArgument('password'));

        $signature = $mlDsaWrapper->sign($privateKeyWrapper, $input->getArgument('ciphertext'));
        $signatureAsBase = new BigInteger($signature, 256);

        $output->writeln('Signature:');
        $output->writeln($signatureAsBase->toString());

        return Command::SUCCESS;
    }
}
