
<?php
session_start();

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/../vendor/autoload.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $nom = trim($_POST["name"]);
    $prenom = trim($_POST["last_name"]);
    $telephone = trim($_POST["phone"]);
    $date = $_POST["birth_date"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    // 1. Vérifier le format de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Email invalide.";

    // 2. Vérifier les mots de passe
    } elseif ($password !== $confirm) {

        $error = "Passwords do not match";

    } else {

        try {

            // 3. Vérifier si l'email existe
            $check = $pdo->prepare(
                "SELECT id_client FROM Client WHERE email = :email"
            );

            $check->execute([":email" => $email]);

            if ($check->fetch()) {

                $error = "Cet email existe déjà !";

            } else {

                // 4. Générer un code de 6 chiffres
                $code = str_pad(
                    random_int(0, 999999),
                    6,
                    "0",
                    STR_PAD_LEFT
                );

                // 5. Stocker les informations temporairement
                $_SESSION["pending_client"] = [
                    "email" => $email,
                    "nom" => $nom,
                    "prenom" => $prenom,
                    "telephone" => $telephone,
                    "date" => $date,
                    "password" => password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    ),
                    "code" => password_hash(
                        $code,
                        PASSWORD_DEFAULT
                    ),
                    "expires" => time() + 600,
                    "attempts" => 0
                ];

                // 6. Envoyer le code par email
                try {

                    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;

                    $mail->Username = 'dentistecabinedz@gmail.com';
                    $mail->Password = 'xofi divm gqrk kjiu';

                    $mail->SMTPSecure =
                        PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

                    $mail->Port = 587;

                    $mail->setFrom(
                        'dentistecabinedz@gmail.com',
                        'Cabinet Dentaire'
                    );

                    $mail->addAddress($email, $nom);

                    $mail->Subject = "Code de verification";
                    $mail->Body = "Votre code de verification est : " . $code;

                    $mail->send();

                    $success = "Code envoyé ! Vérifiez votre email.";

                } catch (\Throwable $e) {

                    unset($_SESSION["pending_client"]);

                    $error = "Impossible d'envoyer le code. Inscription annulée.";
                }
            }

        } catch (\PDOException $e) {

            $error = "Erreur lors de l'inscription.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>

<body>

<?php if ($error): ?>
    <p style="color:red">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($success): ?>

    <p style="color:green">
        <?= htmlspecialchars($success) ?>
    </p>

    <form action="verify.php" method="POST">

        <label>Entrez le code reçu par email :</label>

        <input
            type="text"
            name="code"
            maxlength="6"
            pattern="[0-9]{6}"
            required
        >

        <button type="submit">Vérifier</button>

    </form>

<?php endif; ?>

</body>
</html>
