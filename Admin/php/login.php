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
                $sql = "SELECT id_doctor,niv , nom, prenom, email, password
                        FROM Admin
                        WHERE email = :email";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":email" => $email
                ]);

                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                // 3. Check if admin exists and password is correct
                if ($admin && password_verify($password, $admin["password"])) {

                    // 4. Start a secure session
                    session_regenerate_id(true);

                    $_SESSION["id_admin"] = $admin["id_admin"];
                    $_SESSION["niv"] = $admin["niv"];
                    $_SESSION["nom"] = $admin["nom"];
                    $_SESSION["prenom"] = $admin["prenom"];
                    $_SESSION["email"] = $admin["email"];

                    // 5. Redirect to admin home page
                    header("Location: ../accueil.php");
                    exit();

                } else {

                    $error = "Email or password incorrect.";

                }

            } catch (PDOException $e) {

                $error = "Database error. Please try again.";

            }
        }
    }
?>