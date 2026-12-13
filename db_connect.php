<?php
    // database server
    $host = "127.0.0.1";

    // database name
    $db = "login";

    // database user
    $user = "root";

    $pass = "";

    // configure PDO connection
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    // create PDO instance
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
?>