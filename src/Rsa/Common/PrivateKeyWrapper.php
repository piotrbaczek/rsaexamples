<?php

namespace piotrbaczek\rsaexamples\Rsa\Common;

use phpseclib4\Crypt\Common\PrivateKey;
use phpseclib4\Math\BigInteger;
use ReflectionException;
use ReflectionObject;

class PrivateKeyWrapper extends KeyWrapper
{
    public function __construct(private PrivateKey $key)
    {

    }

    public function getKey(): PrivateKey
    {
        return $this->key;
    }

    /**
     * @return PublicKeyWrapper
     */
    public function getPublicKey(): PublicKeyWrapper
    {
        return new PublicKeyWrapper($this->getKey()->getPublicKey());
    }

    /**
     * @return BigInteger[]
     * @throws ReflectionException
     */
    public function getPrimes(): array
    {
        $reflectionObject = new ReflectionObject($this->getKey());
        $primes = $reflectionObject->getProperty('primes');
        $primes->setAccessible(true);

        return $primes->getValue($this->getKey());
    }

    public function decrypt(string $ciphertext): bool|string
    {
        return $this->getKey()->decrypt($ciphertext);
    }

    /**
     * @param string $type
     * @return string
     */
    public function toString(string $type): string
    {
        return $this->getKey()->toString($type);
    }

    /**
     * @throws ReflectionException
     */
    public function getPrivateExponent(): BigInteger
    {
        $reflectionObject = new ReflectionObject($this->getKey());
        $privateExponent = $reflectionObject->getProperty('privateExponent');
        $privateExponent->setAccessible(true);

        return $privateExponent->getValue($this->getKey());
    }

    public function setPassword(string $password): static
    {
        $this->key = $this->key->withPassword($password);

        return $this;
    }
}
