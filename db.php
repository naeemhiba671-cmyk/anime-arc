<?php

function databaseConnection(): mysqli
{
    $host = '127.0.0.1';
    $username = 'root';
    $password = '';
    $database = 'comments_db';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $server = new mysqli($host, $username, $password);
        $server->set_charset('utf8mb4');
        $server->query("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $server->select_db($database);
        $server->query(
            "CREATE TABLE IF NOT EXISTS comments (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                name VARCHAR(100) NOT NULL,
                comment TEXT NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB"
        );

        return $server;
    } catch (mysqli_sql_exception $error) {
        http_response_code(500);
        die(
            'Database connection failed. Start MySQL in XAMPP, then confirm that MySQL is available ' .
            'at 127.0.0.1 and the root account has no password. ' .
            'Details: ' . htmlspecialchars($error->getMessage())
        );
    }
}
