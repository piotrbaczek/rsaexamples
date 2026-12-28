<?php

namespace piotrbaczek\rsaexamples\MlDsa\Common;

interface MlDsaInterface
{
    public function generate(MlDsaAlgorithm $algorithm, string $context): PrivateKeyWrapper;

    public function loadPrivateKey(string $key, string $password = ''): PrivateKeyWrapper;

    public function loadPublicKey(string $key): PublicKeyWrapper;

    public function sign(PrivateKeyWrapper $privateKeyWrapper, string $message): array|string;

    public function verify(PublicKeyWrapper $publicKeyWrapper, string $message, string $signature): bool;
}
