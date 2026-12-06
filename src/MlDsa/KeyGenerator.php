<?php

namespace piotrbaczek\rsaexamples\MlDsa;

use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaAlgorithm;
use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaInterface;

readonly class KeyGenerator
{
    public function __construct(private MlDsaInterface $mldsa)
    {
    }
    public function generate(
        string $algorithm,
        string $password,
        string $directoryPath,
        string $privateKeyFileName,
        string $publicKeyFileName
    ): bool {
        $privateKey = $this->mldsa->generate(MlDsaAlgorithm::tryFrom($algorithm));

        $privateKeyAsString = $privateKey
            ->setPassword($password)
            ->setContext('rsa/examples')
            ->toString('PKCS8');

        $publicKeyAsString = $privateKey->getPublicKey()->toString('PKCS8');

        $privateKeySaved = file_put_contents(
            $directoryPath . DIRECTORY_SEPARATOR . $privateKeyFileName,
            $privateKeyAsString
        ) !== false;

        $publicKeySaved = file_put_contents(
            $directoryPath . DIRECTORY_SEPARATOR . $publicKeyFileName,
            $publicKeyAsString
        ) !== false;

        return $privateKeySaved && $publicKeySaved;
    }
}
