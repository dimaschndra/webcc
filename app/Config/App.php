<?php

namespace App\Config;

class App
{
    public static function name(): string
    {
        return Env::get('APP_NAME', 'NextIntern') ?? 'NextIntern';
    }

    public static function dbHost(): string
    {
        return Env::get('DB_HOST', 'localhost') ?? 'localhost';
    }

    public static function dbPort(): string
    {
        return Env::get('DB_PORT', '3306') ?? '3306';
    }

    public static function dbName(): string
    {
        return Env::get('DB_NAME', 'nextintern_db') ?? 'nextintern_db';
    }

    public static function dbUser(): string
    {
        return Env::get('DB_USER', 'root') ?? 'root';
    }

    public static function dbPass(): string
    {
        return Env::get('DB_PASS', '') ?? '';
    }

    public static function dbCharset(): string
    {
        return Env::get('DB_CHARSET', 'utf8mb4') ?? 'utf8mb4';
    }
}
