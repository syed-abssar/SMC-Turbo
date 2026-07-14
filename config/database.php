<?php
/**
 * Database Configuration
 *
 * Centralized database connection settings.
 * Update values in .env or set environment variables for production.
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'smc_turbo');

function getDbConnection() {
    static $conn = null;
    if ($conn === null) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$conn) {
            error_log('Database connection failed: ' . mysqli_connect_error());
            die('Database connection failed. Please check configuration.');
        }
    }
    return $conn;
}
