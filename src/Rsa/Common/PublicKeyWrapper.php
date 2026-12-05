<?php

namespace piotrbaczek\rsaexamples\Rsa\Common;

use phpseclib4\Crypt\Common\PublicKey;

class PublicKeyWrapper extends KeyWrapper
{
    public function __construct(private readonly PublicKey $key)
    {

    }

    public function getKey(): PublicKey
    {
        return $this->key;
    }


    public function encrypt(string $message): string
    {
        return $this->getKey()->encrypt($message);
    }

    public function toString(string $type): string
    {
        return $this->getKey()->toString($type);
    }
}
