<?php

namespace piotrbaczek\rsaexamples\MlDsa\Common;

use phpseclib4\Crypt\MLDSA\PrivateKey;

class PrivateKeyWrapper
{
    public function __construct(private PrivateKey $key)
    {
    }

    public function setPassword(string $password): static
    {
        $this->key = $this->key->withPassword($password);

        return $this;
    }

    public function setContext(string $context): static
    {
        $this->key = $this->key->withContext($context);

        return $this;
    }

    public function toString(string $type): string
    {
        return $this->key->toString($type);
    }

    public function getPublicKey(): PublicKeyWrapper
    {
        return new PublicKeyWrapper($this->key->getPublicKey());
    }

    public function sign(string $message): array|string
    {
        return $this->key->sign($message);
    }
}
