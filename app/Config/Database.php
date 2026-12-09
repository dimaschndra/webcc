<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                App::dbHost(),
                App::dbPort(),
                App::dbName(),
                App::dbCharset()
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, App::dbUser(), App::dbPass(), $options);
            } catch (PDOException $e) {
                http_response_code(500);
                echo '<h1>Database Error</h1>';
                echo '<p>Koneksi database gagal. Pastikan <code>' . htmlspecialchars(App::dbName()) . '</code> sudah diimport atau klik Update Database di halaman login.</p>';
                exit;
            }
        }

        return self::$instance;
    }

    public static function getServerConnection(): PDO
    {
        $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', App::dbHost(), App::dbPort(), App::dbCharset());
        return new PDO($dsn, App::dbUser(), App::dbPass(), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }
}
