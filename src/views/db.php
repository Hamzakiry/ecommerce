<?php

$host = 'localhost';
$name = 'ecommerce22';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    die("Connection error : " . $exception->getMessage());
}
?>