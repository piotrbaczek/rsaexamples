<?php

namespace piotrbaczek\rsaexamples\Rsa\Common;

class PublicKeyWrapper extends KeyWrapper
{
    public function encrypt(string $message)
    {
        return $this->getAsymmetricKey()->encrypt($message);
    }

    public function toString(string $type): string
    {
        return $this->getAsymmetricKey()->toString($type);
    }
}
