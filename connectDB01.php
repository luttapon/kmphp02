<?php
    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "test_dti_db";

    $conn = new mysqli($host, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully";
