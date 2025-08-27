<?php

require __DIR__ . '/vendor/autoload.php';

use function Swoole\Coroutine\run;

run(function () {
    $redis = new Redis();
    $redis->connect('127.0.0.1', 9509);
    $result = $redis->rawCommand('add', 1, 2);
    var_dump($result);

    $result = $redis->rawCommand('sum', 2, 3);
    var_dump($result);

    $result = $redis->rawCommand('concat', 'a', 'b');
    var_dump($result);

    $result = $redis->rawCommand('listMethods');
    var_dump($result);
});