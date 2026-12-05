<?php

namespace piotrbaczek\rsaexamples\Rsa\Common;

use phpseclib4\Math\BigInteger;
use ReflectionException;
use ReflectionObject;

abstract class KeyWrapper
{
    public abstract function getKey();

    /**
     * @return BigInteger
     * @throws ReflectionException
     */
    public function getModulus(): BigInteger
    {
        $reflectionObject = new ReflectionObject($this->getKey());
        $modulus = $reflectionObject->getProperty('modulus');
        $modulus->setAccessible(true);

        return $modulus->getValue($this->getKey());
    }

    /**
     * @return BigInteger
     * @throws ReflectionException
     */
    public function getPublicExponent(): BigInteger
    {
        $reflectionObject = new ReflectionObject($this->getKey());
        $publicExponent = $reflectionObject->getProperty('publicExponent');
        $publicExponent->setAccessible(true);

        return $publicExponent->getValue($this->getKey());
    }
}
