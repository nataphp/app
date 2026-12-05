<?php
/**
 * Database connections.
 *
 * The credentials come from the .env. Which connection the app uses is
 * DB_CONFIG in the .env (Database.config); without it, 'default'.
 */

use Nata\Database\ConnectionManager;

ConnectionManager::config('default', [
    'driver' => 'pdo_mysql',
    'host' => env('DB_HOST') ?: 'localhost',
    'port' => (int)(env('DB_PORT') ?: 3306),
    'dbname' => env('DB_DATABASE') ?: 'app',
    'user' => env('DB_USERNAME') ?: 'root',
    'password' => (string)env('DB_PASSWORD'),
    'charset' => 'utf8mb4',
]);
