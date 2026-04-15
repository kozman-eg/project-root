<?php

declare(strict_types=1);

use App\Core\Application;
use App\Exceptions\Handler;


require dirname(__DIR__) . '/vendor/autoload.php';

set_exception_handler([Handler::class, 'handle']);

$app = new Application(
    dirname(__DIR__)
);

$app->run();

