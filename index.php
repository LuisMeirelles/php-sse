<?php

require_once './include/headers.php';
require_once './include/redis.php';

$HOSTNAME = getenv('REDIS_HOST');
$PORT = getenv('REDIS_PORT');

$redisSocket = connectToRedis($HOSTNAME, $PORT);

sendSubscribeCommandToRedis($redisSocket, 'my-channel');

ob_start();

foreach (listenToRedisTopic($redisSocket) as $message) {
    echo "data: $message\n\n";

    ob_flush();
    flush();
}
