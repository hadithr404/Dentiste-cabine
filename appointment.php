<?php
session_start();

if (!isset($_SESSION["id_client"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reserve an appointment - Dentaire Algeriene</title>
    <link rel="stylesheet" href="css/style.css?v=11">
  </head>

  <body>
    <!-- Text inside class="todo" is a placeholder: replace it with your real details. -->
    <header class="top follow">
      <div class="wrap bar">
        <a class="logo" href="accueil.php">Dentaire Algeriene</a>

        <div class="account">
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
              <a href="transaction.php">Transactions</a>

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

    <main class="account-page">
      <!-- PHP: this form posts to php/appointment.php -->
      <!-- Field names: name, birth_date, appointment_date, appointment_time, doctor -->
      <form class="panel" action="php/reserve.php" method="post">
        <h1>Reserve an appointment</h1>

        <div class="field full">
          <label for="name">Patient's name</label>
          <input
            id="name"
            name="name"
            type="text"
            autocomplete="name"
            required
          >
        </div>

        <div class="field full">
          <label for="birth_date">Date of birth</label>
          <input
            id="birth_date"
            name="birth_date"
            type="date"
            autocomplete="bday"
            required
          >
        </div>

        <div class="field">
          <label for="appointment_date">Date of appointment</label>
          <input
            id="appointment_date"
            name="date_appointment"
            type="date"
            required
          >
        </div>

        <!-- Opening hours: 08:00 to 16:30, every 30 minutes (step is in seconds) -->
        <div class="field">
          <label for="appointment_time">Hour of appointment</label>
          <input
            id="appointment_time"
            name="time_appointment"
            type="time"
            min="08:00"
            max="16:30"
            step="1800"
            required
          >
        </div>

        <div class="field full">
          <label for="doctor">Doctor</label>
          <select id="doctor" name="id_medecin" required>
            <option value="">Choose a doctor</option>

            <!-- PHP: start of the loop, one option for each doctor (value = the doctor's id) -->
            <option value="1">Dr. First Last</option>
            <!-- PHP: end of the loop -->

            <!-- Sample doctors: delete them when your loop works -->
            <option value="2">Dr. Second Last</option>
            <option value="3">Dr. Third Last</option>
          </select>
        </div>

        <button class="btn reserve full" type="submit">Reserve</button>
      </form>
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
