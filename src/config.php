<?php
// src/config.php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'marcar_automoveis';
$DB_USER = 'root';
$DB_PASS = '';
$DSN = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

function dbConnect() {
    global $DSN, $DB_USER, $DB_PASS, $options;
    return new PDO($DSN, $DB_USER, $DB_PASS, $options);
}
