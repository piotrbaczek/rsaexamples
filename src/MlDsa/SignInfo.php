<?php

namespace piotrbaczek\rsaexamples\MlDsa;

use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaInterface;
use piotrbaczek\rsaexamples\MlDsa\Common\PrivateKeyWrapper;

readonly class SignInfo
{
    public function __construct(private MlDsaInterface $mlDsa)
    {
    }

    public function sign(PrivateKeyWrapper $privateKeyWrapper, string $message): array|string
    {
        return $this->mlDsa->sign($privateKeyWrapper, $message);
    }
}
