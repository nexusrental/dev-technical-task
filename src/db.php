<?php
declare(strict_types=1);

/**
 * Hard-coded SQLite connection to keep interview setup simple.
 * Expected DB file: var/checkout.sqlite
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $path = __DIR__ . '/../db.sqlite';
    if (!file_exists($path)) {
        throw new RuntimeException('Database file not found. Run: sqlite3 var/checkout.sqlite < schema.sql');
    }

    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $pdo;
}
