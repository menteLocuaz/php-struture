<?php

require __DIR__ . '/../vendor/autoload.php';

use OpenApi\Generator;

$openapi = new Generator()->generete(source: __DIR__ . '/../app');

header(header: 'Content-Type: application/json');
echo $openapi->toJson();
