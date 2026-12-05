<?php

namespace piotrbaczek\rsaexamples\Rsa\Common;

use phpseclib4\Crypt\RSA;
use phpseclib4\Crypt\RSA\PrivateKey;
use phpseclib4\Crypt\RSA\PublicKey;
use PHPUnit\Framework\Assert;

class RsaWrapper implements RsaInterface
{
    /**
     * @param int $bits
     * @return PrivateKeyWrapper
     */
    public function createKey(int $bits = 2048): PrivateKeyWrapper
    {
        return new PrivateKeyWrapper(RSA::createKey($bits));
    }

    /**
     * Load privateKey
     * @param string $key
     * @param string $password
     * @return PrivateKeyWrapper
     */
    public function loadPrivateKey(string $key, string $password = ''): PrivateKeyWrapper
    {
        $privateKey = RSA::loadPrivateKey($key, $password);

        Assert::assertInstanceOf(PrivateKey::class, $privateKey);

        return new PrivateKeyWrapper($privateKey);
    }

    /**
     * Load public key
     * @param string $key
     * @return PublicKeyWrapper
     */
    public function loadPublicKey(string $key): PublicKeyWrapper
    {
        $publicKey = RSA::loadPublicKey($key);

        Assert::assertInstanceOf(PublicKey::class, $publicKey);

        return new PublicKeyWrapper($publicKey);
    }

    /**
     * Encrypt message
     * @param PublicKeyWrapper $publicKeyWrapper
     * @param string $message
     * @return string
     */
    public function encrypt(PublicKeyWrapper $publicKeyWrapper, string $message): string
    {
        return $publicKeyWrapper->encrypt($message);
    }

    /**
     * Decrypt ciphertext
     * @param PrivateKeyWrapper $privateKeyWrapper
     * @param string $cipherText
     * @return string
     */
    public function decrypt(PrivateKeyWrapper $privateKeyWrapper, string $cipherText): string
    {
        return $privateKeyWrapper->decrypt($cipherText);
    }
}
