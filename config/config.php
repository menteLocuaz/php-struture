<?php

function config($key, $default = null): mixed
{
    return $_ENV[$key] ?? $default;
}
