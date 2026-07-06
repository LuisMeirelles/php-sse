<?php

namespace App;

use Generator;
use RuntimeException;

readonly class Redis
{
    /** @var resource $socket */
    private mixed $socket;

    public function __construct(string $hostname, string $port)
    {
        $socket = fsockopen($hostname, $port, $errno, $errstr, 5);

        if (!$socket) {
            throw new RuntimeException("Error: $errstr ($errno)");
        }

        $this->socket = $socket;
    }

    public function subscribe(string $topic): void
    {
        $command = "SUBSCRIBE $topic\r\n";
        fwrite($this->socket, $command);
    }

    public function messages(): Generator
    {
        while (!feof($this->socket)) {
            $line = fgets($this->socket);

            if ($line === false) {
                throw new RuntimeException('Error reading from Redis socket');
            }

            if (trim($line) !== '') {
                $message = trim($line);

                if ($message[0] === '*' || $message[0] === '$') {
                    continue;
                }

                yield $message;
            }
        }
    }
}