<?php

include __DIR__ . '/../../vendor/autoload.php';

use piotrbaczek\rsaexamples\Console\Aes\EncryptionInfo as AesEncryptionInfo;
use piotrbaczek\rsaexamples\Console\MlDsa\PublicKeyInfo as MlDsaPublicKeyInfo;
use piotrbaczek\rsaexamples\Console\Rsa\EncryptionInfo as RsaEncryptionInfo;
use piotrbaczek\rsaexamples\Console\Rsa\GenerateKey as RsaGenerateKey;
use piotrbaczek\rsaexamples\Console\MlDsa\GenerateKey as MlDsaGenerateKey;
use piotrbaczek\rsaexamples\Console\MlDsa\SignInfo as MlDsaSign;
use piotrbaczek\rsaexamples\Console\Rsa\PrivateKeyInfo;
use piotrbaczek\rsaexamples\Console\Rsa\PublicKeyInfo as RsaPublicKeyInfo;
use Symfony\Component\Console\Application;

$application = new Application();
$application->addCommand(new RsaPublicKeyInfo('rsa:pub_key_info'));
$application->addCommand(new PrivateKeyInfo('rsa:priv_key_info'));
$application->addCommand(new RsaEncryptionInfo('rsa:encrypt'));
$application->addCommand(new RsaGenerateKey('rsa:generate_key'));

$application->addCommand(new AesEncryptionInfo('aes:encrypt'));

$application->addCommand(new MlDsaGenerateKey('ml-dsa:generate_key'));
$application->addCommand(new MlDsaPublicKeyInfo('ml-dsa:pub_key_info'));
$application->addCommand(new MlDsaSign('ml-dsa:sign'));

$application->run();
