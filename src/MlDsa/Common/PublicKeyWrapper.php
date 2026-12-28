<?php

namespace piotrbaczek\rsaexamples\MlDsa\Common;

use phpseclib4\Crypt\MLDSA\PublicKey;

readonly class PublicKeyWrapper
{
    public function __construct(private PublicKey $key)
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

    public function getParameterSet(): string
    {
        return $this->getKey()->getParameterSet();
    }

    public function getHash(): string
    {
        return $this->getKey()->getHash()->getHash();
    }

    public function getComment(): ?string
    {
        return $this->getKey()->getComment();
    }

    public function verify(string $message, string $signature): bool
    {
        return $this->getKey()->verify($message, $signature);
    }
}
