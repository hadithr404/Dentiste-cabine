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
    <title>Home - Dentaire Algeriene</title>
    <link rel="stylesheet" href="css/style.css?v=11">
  </head>

  <body>
    <!-- Text inside class="todo" is a placeholder: replace it with your real details. -->
    <header class="top follow">
      <div class="wrap bar client-bar">
        <a class="logo" href="#home">Dentaire Algeriene</a>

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

              <a href="transaction.php">Transactions</a>

              <!-- php/logout.php is still to be written -->
              <a class="logout" href="php/logout.php">Log out</a>
            </div>
          </details>
        </div>
      </div>

      <nav class="wrap tabs" aria-label="Main">
        <a class="on" href="#home" aria-current="page">Home</a>

        <!-- services.html and aboutus.html are still to be built -->
        <a href="services.html">Services</a>
        <a href="aboutus.html">About Us</a>
        <a href="#contact">Contact</a>
      </nav>
    </header>

    <main id="home">
      <section class="hero">
        <div class="wrap">
          <h1>Dental care for the whole family</h1>
          <p>Check-ups, cleaning and treatment for adults and children.</p>
        </div>
      </section>

      <section class="tint" id="about">
        <div class="wrap block intro">
          <div>
            <h2>Welcome to Dentaire Algeriene</h2>

            <p>
              Our cabin is a calm place to look after your teeth. We take the time to
              explain what we see, what we suggest and what it costs before any treatment
              starts.
            </p>

            <p>
              If a visit to the dentist makes you nervous, tell us when you book. We will
              go at your pace.
            </p>

            <a class="btn" href="#contact">Meet us</a>
          </div>

          <!-- Stock photos for now. Replace them with photos of your own cabin and team. -->
          <div class="photos">
            <figure class="tall">
              <img
                src="images/welcome.jpg"
                alt="A dentist showing a patient a tablet while a colleague looks on"
              >
            </figure>

            <figure>
              <img src="images/room.jpg" alt="A treatment room with a dental chair">
            </figure>

            <figure>
              <img src="images/treatment.jpg" alt="A dentist treating a patient">
            </figure>
          </div>
        </div>
      </section>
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
