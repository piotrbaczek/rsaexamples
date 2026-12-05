<?php

namespace piotrbaczek\rsaexamples\Mldsa;

use phpseclib4\Crypt\MLDSA;

class KeyGenerator
{
    public function generate()
    {
        $private = MLDSA::createKey('ML-DSA-65');
        var_dump($private);
    }
}