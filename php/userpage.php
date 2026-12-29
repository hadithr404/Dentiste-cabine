<?php

$host = "localhost";
$port = "3306";
$dbname = "cabinet_medical";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion réussie";

} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}