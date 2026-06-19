<?php

$host = 'localhost';
$dbname = 'diamond_auto';
$username = 'root';
$password = '';

try {
    $connection = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
} catch (PDOException $exeption) {
    echo "Erreur de connexion : " . $exeption->getMessage();
}
