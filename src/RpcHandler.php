<?php
namespace Huangdijia\RedisRpc;

/**
 * RPC 方法注册与调度
 */
final class RpcHandler
{
    /** @var array<string, callable> */
    private array $methods = [];

    public function register(string $name, callable $fn): void
    {
        $this->methods[$name] = $fn;
    }

    public function call(string $method, array $params)
    {
        if (!isset($this->methods[$method])) {
            throw new \RuntimeException("Method not found: {$method}", 404);
        }
        return ($this->methods[$method])(...$params);
    }

    /** 内置方法：列出可用方法 */
    public function listMethods(): array
    {
        return array_keys($this->methods);
    }
}