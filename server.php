<?php

require __DIR__ . '/vendor/autoload.php';

use Huangdijia\RedisRpc\Resp3Packer;
use Huangdijia\RedisRpc\RpcHandler;
use Swoole\Server;

$rpc = new RpcHandler();
// 注册示例方法
$rpc->register('add', fn (int $a, int $b) => $a + $b);
$rpc->register('concat', fn (string $a, string $b) => $a . $b);
$rpc->register('sum', fn (...$args) => array_sum($args));
$rpc->register('sleep', function (int $ms): string {
    usleep($ms * 1000);
    return "slept {$ms}ms";
});
$rpc->register('listMethods', fn () => $rpc->listMethods());
$packer = new Resp3Packer();

$serv = new Server('0.0.0.0', 9509);
$serv->set(['open_eof_check' => false]); // RESP 用长度，不用 EOF

$serv->on('Receive', function ($serv, $fd, $reactorId, $data) use ($packer, $rpc) {
    $data = $packer->unpack($data);
    $method = $data[0];
    $data = array_slice($data, 1);
    var_dump($method, $data);

    $result = $rpc->call($method, $data);

    $serv->send($fd, $packer->pack($result));
});

$serv->start();
