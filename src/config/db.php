<?php
require_once __DIR__ . '/../classe/database.php';
$connection = new connection(getenv('DB_HOST'),getenv('DB_PORT'),getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'));
$pdo = $connection->get_PDO();
?>
