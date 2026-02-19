<?php
    $host = "localhost";
    $username = "u231198616_dti268";
    $password = "Dti028074500";
    $dbname = "u231198616_dti268_db";

    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    $conn = new mysqli($dsn, $username, $password);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully";