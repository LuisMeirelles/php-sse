<?php

require_once './vendor/autoload.php';
require_once './include/headers.php';

use App\Redis;

$HOSTNAME = getenv('REDIS_HOST');
$PORT = getenv('REDIS_PORT');

$redis = new Redis($HOSTNAME, $PORT);

$redis->subscribe('my-channel');

ob_start();

foreach ($redis->messages() as $message) {
    echo "data: $message\n\n";

    ob_flush();
    flush();
}
