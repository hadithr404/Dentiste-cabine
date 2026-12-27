<?php

$host = "127.0.0.1";
$port = "3306";
$dbname = "cabinet_medical";
$user = "clinique_app";
$pass = "MyNewPass123!";

try {

    // 1. Connexion au serveur MySQL
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // 2. Créer la base de données
    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS `$dbname`
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci"
    );

    // 3. Sélectionner la base de données
    $pdo->exec("USE `$dbname`");

    // 4. Créer la table Client
    $sql = "CREATE TABLE IF NOT EXISTS Client (

        id_client INT AUTO_INCREMENT PRIMARY KEY,

        email VARCHAR(255) NOT NULL UNIQUE,

        nom VARCHAR(100) NOT NULL,

        prenom VARCHAR(100) NOT NULL,

        `number` VARCHAR(20) NOT NULL,

        date_naissance DATE NOT NULL,

        password VARCHAR(255) NOT NULL

    )";

    $pdo->exec($sql);

} catch (PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());

}

?>