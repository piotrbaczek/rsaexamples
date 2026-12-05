<?php

namespace piotrbaczek\rsaexamples\Mldsa\Common;

enum MlDsaAlgorithm: string
{
    case LOWEST = 'ML-DSA-44';
    case MEDIUM = 'ML-DSA-65';
    case HIGHEST = 'ML-DSA-87';
}
