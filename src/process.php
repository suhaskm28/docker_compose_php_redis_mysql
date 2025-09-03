<?php
// process.php

// MariaDB configuration
$dbHost = 'mysql';       // matches docker-compose service name
$dbUser = 'php';
$dbPass = 'php';
$dbName = 'cloud_computing';

// Connect to MariaDB
$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Check connection
if ($mysqli->connect_errno) {
    echo "Failed to connect to MariaDB: " . $mysqli->connect_error . "<br>";
    exit();
} else {
    echo "SQL connected successfully!<br>";
    echo "Server Info: " . $mysqli->server_info . "<br>";
}

$mysqli->close();
