<?php

namespace piotrbaczek\rsaexamples\MlDsa\Common;

use phpseclib4\Crypt\MLDSA;
use PHPUnit\Framework\Assert;

class MlDsaWrapper implements MlDsaInterface
{
    public function generate(MlDsaAlgorithm $algorithm): PrivateKeyWrapper
    {
        return new PrivateKeyWrapper(MLDSA::createKey($algorithm->value));
    }

    public function loadPublicKey(string $key): PublicKeyWrapper
    {
        $publicKey = MLDSA::loadPublicKey($key);

        Assert::assertInstanceOf(MLDSA\PublicKey::class, $publicKey);

        return new PublicKeyWrapper($publicKey);
    }
}
