<?php

namespace piotrbaczek\rsaexamples\MlDsa;

use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaInterface;
use piotrbaczek\rsaexamples\MlDsa\Common\PrivateKeyWrapper;
use piotrbaczek\rsaexamples\MlDsa\Common\PublicKeyWrapper;

readonly class SignExample
{
    public function __construct(private MlDsaInterface $mlDsa)
    {
    }

    public function sign(PrivateKeyWrapper $privateKeyWrapper, string $message): array|string
    {
        return $this->mlDsa->sign($privateKeyWrapper, $message);
    }

    public function verify(PublicKeyWrapper $publicKeyWrapper, string $message, string $signature): bool
    {
        return $this->mlDsa->verify($publicKeyWrapper, $message, $signature);
    }
}
