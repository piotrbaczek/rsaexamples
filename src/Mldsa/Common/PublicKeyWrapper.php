<?php

namespace piotrbaczek\rsaexamples\Mldsa\Common;

use phpseclib4\Crypt\MLDSA\PublicKey;

class PublicKeyWrapper
{
    public function __construct(private readonly PublicKey $key)
    {

    }

    public function getKey(): PublicKey
    {
        return $this->key;
    }

    public function toString(string $type): string
    {
        return $this->getKey()->toString($type);
    }
}