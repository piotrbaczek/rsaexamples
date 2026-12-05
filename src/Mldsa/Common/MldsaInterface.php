<?php

namespace piotrbaczek\rsaexamples\Mldsa\Common;

interface MldsaInterface
{
    public function generate(MlDsaAlgorithm $algorithm): PrivateKeyWrapper;
}