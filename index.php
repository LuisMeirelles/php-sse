<?php

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

$hostname = getenv('REDIS_HOST');
$port = getenv('REDIS_PORT');

$redisSocket = fsockopen($hostname, $port, $errno, $errstr, 5);

if (!$redisSocket) {
    die("Error: $errstr ($errno)\n");
}

$command = "SUBSCRIBE my-channel\r\n";
fwrite($redisSocket, $command);

ob_start();

while (!feof($redisSocket)) {
    $line = fgets($redisSocket);

    if ($line === false) {
        die("Error reading from Redis socket\n");
    }

    if (trim($line) !== '') {
        $message = trim($line);

        if ($message[0] === '*' || $message[0] === '$') {
            continue;
        }

        echo "data: $message\n\n";

        ob_flush();
        flush();
    }
}
