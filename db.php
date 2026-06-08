<?php
/**
 * EduBengal - Database Configuration
 * Science Fair Educational Platform | XAMPP Localhost
 */

declare(strict_types=1);

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'science_fair_edu');
define('DB_CHARSET', 'utf8mb4');

/**
 * Create and return a MySQLi connection instance.
 */
function getDBConnection(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $connection->set_charset(DB_CHARSET);
    } catch (mysqli_sql_exception $e) {
        error_log('EduBengal DB Error: ' . $e->getMessage());
        die('<div style="font-family:sans-serif;padding:2rem;text-align:center;">
            <h2 style="color:#0d6e4f;">EduBengal</h2>
            <p>Database connection failed. Please import <code>database.sql</code> via phpMyAdmin.</p>
            <p style="color:#666;font-size:0.9rem;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
        </div>');
    }

    return $connection;
}
