<?php

namespace piotrbaczek\rsaexamples\MlDsa;

use piotrbaczek\rsaexamples\MlDsa\Common\MlDsaInterface;
use piotrbaczek\rsaexamples\MlDsa\Common\PublicKeyWrapper;

class PublicKeyInfo
{
    private PublicKeyWrapper $key;
    public function __construct(private MlDsaInterface $mldsa)
    {
    }

    public function loadKey(string $path): true
    {
        $publicFileContents = file_get_contents($path);

        $this->key = $this->mldsa->loadPublicKey($publicFileContents);

        return true;
    }

    public function getHash(): string
    {
        return $this->key->getHash();
    }

    public function getComment(): ?string
    {
        return $this->key->getComment();
    }

    public function getParameterSet(): string
    {
        return $this->key->getParameterSet();
    }

    public function getContext(): string
    {
        return $this->key->getContext();
    }
}