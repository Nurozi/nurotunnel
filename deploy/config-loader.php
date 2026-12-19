<?php

$credentials = require '/etc/nurotunnel/credentials.php';
$dbhost = 'localhost';
$dbname = $credentials['database'];
$usernamedb = $credentials['dbuser'];
$passworddb = $credentials['dbpass'];
$APIKEY = $credentials['token'];
$adminnumber = $credentials['admin'];
$domainhosts = $credentials['domain'];
$usernamebot = $credentials['username'];
$request_exec_timeout = null;
$pdo = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4", $usernamedb, $passworddb, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
