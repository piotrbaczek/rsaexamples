<?php

namespace piotrbaczek\rsaexamples\MlDsa\Common;

use phpseclib4\Crypt\MLDSA;
use PHPUnit\Framework\Assert;

class MlDsaWrapper implements MlDsaInterface
{
    public function generate(MlDsaAlgorithm $algorithm, string $context): PrivateKeyWrapper
    {
        $key = MLDSA::createKey($algorithm->value)
            ->withContext($context);

        return new PrivateKeyWrapper($key);
    }

    public function loadPrivateKey(string $key, string $password = ''): PrivateKeyWrapper
    {
        $privateKey = MLDSA::loadPrivateKey($key, $password);

        Assert::assertInstanceOf(MLDSA\PrivateKey::class, $privateKey);

        return new PrivateKeyWrapper($privateKey);
    }

    public function loadPublicKey(string $key): PublicKeyWrapper
    {
        $publicKey = MLDSA::loadPublicKey($key);

        Assert::assertInstanceOf(MLDSA\PublicKey::class, $publicKey);

        return new PublicKeyWrapper($publicKey);
    }

    public function sign(PrivateKeyWrapper $privateKeyWrapper, string $message): array|string
    {
        return $privateKeyWrapper->sign($message);
    }

    public function verify(PublicKeyWrapper $publicKeyWrapper, string $message, string $signature): bool
    {
        return $publicKeyWrapper->verify($message, $signature);
    }
}
