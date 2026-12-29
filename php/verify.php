
<?php
session_start();

require_once __DIR__ . "/db.php";

if (!isset($_SESSION["pending_client"])) {
    exit("Aucune inscription en attente.");
}

$client = $_SESSION["pending_client"];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Requête invalide.");
}

// 1. Vérifier l'expiration du code
if (time() > $client["expires"]) {
    unset($_SESSION["pending_client"]);
    exit("Code expiré. Veuillez recommencer l'inscription.");
}

// 2. Limiter les tentatives
if ($client["attempts"] >= 5) {
    unset($_SESSION["pending_client"]);
    exit("Trop de tentatives. Veuillez recommencer.");
}

$code = trim($_POST["code"]);

// 3. Vérifier le code
if (!password_verify($code, $client["code"])) {

    $_SESSION["pending_client"]["attempts"]++;

    exit("Code incorrect. Réessayez.");

}

try {

    // 4. Vérifier encore si l'email existe
    $check = $pdo->prepare(
        "SELECT id_client FROM Client WHERE email = :email"
    );

    $check->execute([
        ":email" => $client["email"]
    ]);

    if ($check->fetch()) {
        unset($_SESSION["pending_client"]);
        exit("Cet email existe déjà.");
    }

    // 5. Créer le compte après vérification
    $sql = "INSERT INTO Client
            (email, nom, prenom, number, date_naissance, password)
            VALUES
            (:email, :nom, :prenom, :number, :date, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":email" => $client["email"],
        ":nom" => $client["nom"],
        ":prenom" => $client["prenom"],
        ":number" => $client["telephone"],
        ":date" => $client["date"],
        ":password" => $client["password"]
    ]);

    // 6. Supprimer les informations temporaires
    unset($_SESSION["pending_client"]);

    echo "Inscription réussie ! Votre email est vérifié.";
    header("Location: ../accueil.php");
                exit();

} catch (PDOException $e) {
    echo "Erreur lors de la création du compte.";
}
?>
