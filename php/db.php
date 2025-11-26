<?php
//Настройки подключения
define('DB_HOST', 'localhost');
define('DB_NAME', 'gaming');
define('DB_USER', 'root');
define('DB_PASS', '');

//Глобальная переменная подключения
$db = null;

//Функция инициализации подключения
$dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
    try {
        $db = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (PDOException $e) {
        die('Database connection failed: '.$e->getMessage());
    }

?>