<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My account - Dentaire Algeriene</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>

<!-- Header -->
<header class="top">
    <div class="wrap bar client-bar">

        <!-- Top left: appointment button, then profile -->
        <div class="account">

            <!-- appointment.php is still to be built -->
            <a class="btn green" href="appointment.php">Reserve an appointment</a>

            <!-- Profile: click to open the menu -->
            <details class="profile">
                <summary>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4.5 3.5-7 8-7s8 2.5 8 7"/>
                    </svg>
                    Profile
                </summary>

                <div class="profile-menu">
                    <span>Name</span>
                    <!-- PHP: replace First with $_SESSION["nom"] -->
                    <strong>First</strong>

                    <span>Last name</span>
                    <!-- PHP: replace Last with $_SESSION["prenom"] -->
                    <strong>Last</strong>

                    <span>Email</span>
                    <!-- PHP: replace the address with $_SESSION["email"] -->
                    <strong>client@example.com</strong>

                    <!-- php/logout.php is still to be written -->
                    <a href="php/logout.php">Log out</a>
                </div>
            </details>

        </div>

        <a class="logo" href="accueil.php">Dentaire Algeriene</a>

    </div>
</header>

<main class="wrap block">

    <!-- PHP: replace First with $_SESSION["nom"] -->
    <h1>Welcome, First</h1>

    <!-- The rest of the page goes here -->

</main>

</body>
</html>
