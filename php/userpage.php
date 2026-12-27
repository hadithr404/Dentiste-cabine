<?php

$host = "127.0.0.1";
$port = "3306";
$dbname = "cabinet_medical";
$user = "clinique_app";
$pass = "MyNewPass123!";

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