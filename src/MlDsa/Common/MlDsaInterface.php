<?php

namespace piotrbaczek\rsaexamples\MlDsa\Common;

interface MlDsaInterface
{
    public function generate(MlDsaAlgorithm $algorithm): PrivateKeyWrapper;

    public function loadPublicKey(string $key): PublicKeyWrapper;
}
