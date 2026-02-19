<?php
    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "test_dti_db";

    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Connected successfully";
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }