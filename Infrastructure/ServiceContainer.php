<?php
declare(strict_types=1);

namespace Infrastructure;


class ServiceContainer
{
    private static array $services = [];


    public static function set($key, $value): void
    {
        self::$services[$key] = $value;
    }

    public static function get($key)
    {
        if (isset(self::$services[$key])) {
            return self::$services[$key];
        }
        return null;
    }

    public static function has(string $key): bool
    {
        return isset(self::$services[$key]);
    }
}