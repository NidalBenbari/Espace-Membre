<?php
$user = 'root';
$password = 'root';
$dbname = 'espace';
$host = "mysql-db";
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
?>