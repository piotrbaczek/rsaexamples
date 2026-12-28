<?php

namespace piotrbaczek\rsaexamples\Console\MlDsa;

use Override;
use phpseclib4\Math\BigInteger;
use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaWrapper;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use piotrbaczek\rsaexamples\MlDsa\SignExample;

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

        $privateKeyPath = realpath(__DIR__ . '/../../../keys') . DIRECTORY_SEPARATOR . 'private_pqc.pem';

        $privateKeyWrapper = $mlDsaWrapper->loadPrivateKey(file_get_contents($privateKeyPath), $input->getArgument('password'));

        $signer = new SignExample($mlDsaWrapper);

        $ciphertext = $input->getArgument('ciphertext');

        $signature = $signer->sign($privateKeyWrapper, $ciphertext);

        $signatureAsBase = new BigInteger($signature, 256);

        $output->writeln(sprintf('Signature: %s', $signatureAsBase->toString()));

        $publicKeyPath = realpath(__DIR__ . '/../../../keys') . DIRECTORY_SEPARATOR . 'public_pqc.pem';

        $publicKeyWrapper = $mlDsaWrapper->loadPublicKey(file_get_contents($publicKeyPath));

        $verificationResult = $signer->verify($publicKeyWrapper, $ciphertext, $signature);

        $output->writeln(sprintf('Verification: %s', $verificationResult ? 'true' : 'false'));

        return Command::SUCCESS;
    }
}
