<?php

function connectToRedis(string $HOSTNAME, string $PORT)
{
    $redisSocket = fsockopen($HOSTNAME, $PORT, $errno, $errstr, 5);

    if (!$redisSocket) {
        die("Error: $errstr ($errno)\n");
    }

    return $redisSocket;
}

/**
 * @param resource $redisSocket
 */
function sendSubscribeCommandToRedis($redisSocket, string $topic): void
{
    $command = "SUBSCRIBE $topic\r\n";
    fwrite($redisSocket, $command);
}

/**
 * @param resource $redisSocket
 */
function listenToRedisTopic($redisSocket): void
{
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
}
