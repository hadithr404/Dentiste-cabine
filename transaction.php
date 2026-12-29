<?php
session_start();

require_once __DIR__ . "/php/db.php";

if (!isset($_SESSION["id_client"])) {
    header("Location: php/login.php");
    exit();
}

$id_client = $_SESSION["id_client"];

// Get client information
$sql = "
    SELECT nom, prenom, email, date_naissance
    FROM Client
    WHERE id_client = :id
";

$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id_client]);

$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    die("Client not found.");
}

// Calculate age
$birth = new DateTime($client["date_naissance"]);
$today = new DateTime();
$age = $birth->diff($today)->y;

$date = $_GET["date"] ?? "";
$patient = trim($_GET["patient"] ?? "");

// Base SQL query
$sql = "
    SELECT
        R.id_rendezvous,
        R.date_rendezvous,
        M.nom AS nom_medecin,
        M.prenom AS prenom_medecin,
        C.nom AS nom_client,
        C.prenom AS prenom_client

    FROM RendezVous R

    INNER JOIN Medecin M
        ON R.id_medecin = M.id_medecin

    INNER JOIN Client C
        ON R.id_client = C.id_client

    WHERE R.id_client = :id_client
";

$params = [
    ":id_client" => $id_client
];

// Search by date
if (!empty($date)) {

    $sql .= " AND DATE(R.date_rendezvous) = :date";

    $params[":date"] = $date;
}

// Search by patient name
if (!empty($patient)) {

    $sql .= " AND (
        C.nom LIKE :nom
        OR C.prenom LIKE :prenom
    )";

    $params[":nom"] = "%" . $patient . "%";
    $params[":prenom"] = "%" . $patient . "%";
}


// Number of transactions per page
$limit = 10;

// Get current page
$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
$page = max(1, $page);

// Count total transactions with the same search conditions
$countSql = "
    SELECT COUNT(*)
    FROM RendezVous R
    INNER JOIN Medecin M
        ON R.id_medecin = M.id_medecin
    INNER JOIN Client C
        ON R.id_client = C.id_client
    WHERE R.id_client = :id_client
";

if (!empty($date)) {
    $countSql .= " AND DATE(R.date_rendezvous) = :date";
}

if (!empty($patient)) {
    $countSql .= " AND (
        C.nom LIKE :nom
        OR C.prenom LIKE :prenom
    )";
}

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalTransactions = $countStmt->fetchColumn();

// Calculate total pages
$totalPages = (int) ceil($totalTransactions / $limit);

// Make sure the page does not exceed the last page
if ($totalPages > 0) {
    $page = min($page, $totalPages);
}

$offset = ($page - 1) * $limit;

// Get transactions for the current page
$sql .= " ORDER BY R.date_rendezvous DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

$stmt->execute();

$rendezvous = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transactions - Dentaire Algeriene</title>
    <link rel="stylesheet" href="css/style.css?v=11">
  </head>

  <body>
    <!-- Text inside class="todo" is a placeholder: replace it with your real details. -->
    <header class="top follow">
      <div class="wrap bar client-bar">
        <a class="logo" href="accueil.php">Dentaire Algeriene</a>

        <div class="account">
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
              <!-- Sample: name (nom) and last name (prenom) of the client -->
             <strong>
               <?= htmlspecialchars($_SESSION["nom"] ?? "Nom absent") ?>
               <?= htmlspecialchars($_SESSION["prenom"] ?? "Prenom absent") ?>
               
              </strong>

              <!-- Sample: email of the client -->
              <span> <?= htmlspecialchars($_SESSION["email"]) ?></span>

              <a href="transaction.php" aria-current="page">Transactions</a>

              <!-- php/logout.php is still to be written -->
              <a class="logout" href="php/logout.php">Log out</a>
            </div>
          </details>
        </div>
      </div>

      <nav class="wrap tabs" aria-label="Main">
        <a href="accueil.php">Home</a>

        <!-- services.html and aboutus.html are still to be built -->
        <a href="services.html">Services</a>
        <a href="aboutus.html">About Us</a>
        <a href="#contact">Contact</a>
      </nav>
    </header>

    <main class="tint">
      <div class="wrap block">
        <!-- Title on the left, search on the right -->
        <div class="table-top">
          <h1>Transactions</h1>

          <!-- Search: sends date and name in the address (GET) -->
          <form class="search" action="transaction.php" method="get">
            <div class="field">
              <label for="date">Date</label>
              <input id="date" name="date" type="date">
            </div>

            <div class="field">
              <label for="name">Patient's name</label>
              <input id="name" name="patient" type="text">
            </div>

            <button class="btn" type="submit">Search</button>
          </form>
        </div>

        <?php if (!empty($rendezvous)): ?>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Hour</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($rendezvous as $r): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($client["prenom"] . " " . $client["nom"]) ?>
                    </td>

                    <td><?= $age ?></td>

                    <td>
                        Dr.
                        <?= htmlspecialchars($r["prenom_medecin"] . " " . $r["nom_medecin"]) ?>
                    </td>

                    <td>
                        <?= date("d/m/Y", strtotime($r["date_rendezvous"])) ?>
                    </td>

                    <td>
                        <?= date("H:i", strtotime($r["date_rendezvous"])) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>
         <?php else: ?>

            <p>You have no appointments yet.</p>

        <?php endif; ?>

        <!-- Pages: the number is sent as page in the address -->
        <!-- After a search, add date and name to these links too -->
        <nav class="pages" aria-label="Pages">

    <!-- Previous -->
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>&date=<?= urlencode($date) ?>&patient=<?= urlencode($patient) ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15 5l-7 7 7 7"/>
            </svg>
        </a>
    <?php else: ?>
        <span class="off">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15 5l-7 7 7 7"/>
            </svg>
        </span>
    <?php endif; ?>

    <!-- Page numbers -->
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

        <a href="?page=<?= $i ?>&date=<?= urlencode($date) ?>&patient=<?= urlencode($patient) ?>"
           class="<?= ($i == $page) ? 'on' : '' ?>"
           <?= ($i == $page) ? 'aria-current="page"' : '' ?>>
            <?= $i ?>
        </a>

    <?php endfor; ?>

    <!-- Next -->
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>&date=<?= urlencode($date) ?>&patient=<?= urlencode($patient) ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    <?php else: ?>
        <span class="off">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 5l7 7-7 7"/>
            </svg>
        </span>
    <?php endif; ?>

</nav>
      </div>
    </main>

    <footer id="contact">
      <div class="wrap block contact">
        <div class="wide">
          <h2>Contact us</h2>
          <p>Call or write to us to book, change or cancel an appointment.</p>

          <ul class="people">
            <li>
              <h3 class="todo">Dr. First Last</h3>
              <p>Dentist</p>
              <a class="todo" href="tel:+000000000">+000 000 000</a>
              <a class="todo" href="mailto:doctor@example.com">doctor@example.com</a>
            </li>

            <li>
              <h3 class="todo">First Last</h3>
              <p>Reception</p>
              <a class="todo" href="tel:+000000000">+000 000 000</a>
              <a class="todo" href="mailto:reception@example.com">reception@example.com</a>
            </li>
          </ul>
        </div>

        <div>
          <h3>Find us</h3>

          <!-- Example location: a dentist in central Algiers. To change it, replace the numbers after q= with your own coordinates or address (use + for spaces). -->
          <iframe
            class="map"
            title="Map showing a dentist in Algiers"
            src="https://www.google.com/maps?q=36.768205,3.054018&amp;z=16&amp;output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
          ></iframe>
        </div>

        <div>
          <h3>Opening hours</h3>

          <dl>
            <dt>Sunday-Wednesday</dt>
            <dd>08:00 to 16:30</dd>

            <dt>Thursday and Saturday</dt>
            <dd>08:00 to 14:00</dd>

            <dt>Friday</dt>
            <dd>Closed</dd>
          </dl>
        </div>
      </div>

      <p class="wrap end">Dotted underlines mark details still to be filled in.</p>
    </footer>

    <a class="to-top" href="#top" aria-label="Back to top">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12 20V4M5 11l7-7 7 7"/>
      </svg>
    </a>
  </body>
</html>
