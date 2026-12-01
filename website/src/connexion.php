<?php
    $servername = getenv('MYSQL_HOST') ?: 'mysql';
    $usernameDB = getenv('MYSQL_USER');
    $password   = getenv('MYSQL_PASSWORD');
    $dbname     = getenv('MYSQL_DATABASE');

    // Create connection
    $conn = new mysqli($servername, $usernameDB, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>