<?php

require __DIR__ . "../vendor/autoload.php";
require __DIR__ . "../config/config.php";

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(paths: __DIR__ . "../");
$dotenv->load();

$app = [
    "name" => config(key: "APP_NAME", default: "MY APP"),
];
