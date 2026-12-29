<?php
session_start();

require_once __DIR__ . "/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Get form information
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        try {

            // 2. Search for the client
            $sql = "SELECT id_client, nom, prenom, email, password
                    FROM Client
                    WHERE email = :email";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":email" => $email
            ]);

            $client = $stmt->fetch(PDO::FETCH_ASSOC);

            // 3. Check if client exists and password is correct
            if ($client && password_verify($password, $client["password"])) {

                // 4. Start a secure session
                session_regenerate_id(true);

                $_SESSION["id_client"] = $client["id_client"];
                $_SESSION["nom"] = $client["nom"];
                $_SESSION["prenom"] = $client["prenom"];
                $_SESSION["email"] = $client["email"];

                // 5. Redirect to client home page
                header("Location: ../accueil.php");
                exit();

            } else {
                 echo "<script>
                 alert('Incorrect email or password!');

                   setTimeout(function() {
                 window.location.href = '../login.html';
                  }, 100);
                 </script>";

                $error = "Email or password incorrect.";
               
    
                
                exit();

            }

        } catch (PDOException $e) {

            $error = "Database error. Please try again.";

        }
    }
}
?>
