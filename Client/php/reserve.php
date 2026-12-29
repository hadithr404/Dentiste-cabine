
<?php
session_start();
require_once __DIR__ . "/db.php";

if (!isset($_SESSION["id_client"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_client = $_SESSION["id_client"];

    $date = $_POST["date_appointment"] ?? "";
    $heure = $_POST["time_appointment"] ?? "";
    $id_medecin = $_POST["id_medecin"] ?? "";

    if (empty($date) || empty($heure) || empty($id_medecin)) {
        die("Please complete all fields.");
    }

    // Combine date and hour
    $date_rendezvous = $date . " " . $heure . ":00";

    // Check that the appointment is in the future
    if (strtotime($date_rendezvous) <= time()) {
        die("Please choose a future appointment.");
    }

    try {

        // Check if doctor exists
        $check = $pdo->prepare("
            SELECT id_medecin
            FROM Medecin
            WHERE id_medecin = ?
        ");

        $check->execute([$id_medecin]);

        if (!$check->fetch()) {
            die("Invalid doctor.");
        }

        // Insert appointment
        $sql = "
            INSERT INTO RendezVous
            (date_rendezvous, id_medecin, id_client)
            VALUES (:date, :medecin, :client)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":date" => $date_rendezvous,
            ":medecin" => $id_medecin,
            ":client" => $id_client
        ]);

        header("Location: ../transaction.php?success=1");
        exit();

    } catch (PDOException $e) {

        die("Database error: " . $e->getMessage());

    }
}
?>
