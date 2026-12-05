<?php

namespace piotrbaczek\rsaexamples\Mldsa\Common;

use phpseclib4\Crypt\MLDSA;

class MldsaWrapper implements MldsaInterface
{
    public function generate(MlDsaAlgorithm $algorithm): PrivateKeyWrapper
    {
        return new PrivateKeyWrapper(MLDSA::createKey($algorithm->value));
    }
}