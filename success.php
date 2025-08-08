<?php
session_start();
if (!isset($_SESSION['user_data'])) {
    header('Location: persoenliche_angaben.php');
    exit;
}

$user = $_SESSION['user_data'];
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.typekit.net/zxu3ayr.css">
    <link href="style.css" rel="stylesheet">
    <title>Persönliche Angaben</title>
    <link rel="icon" type="image/png" href="assets/favicon_bluesea.png">
</head>

<body>
    <header class="site-header">
        <img class="logo" src="assets/bluesea_logo_white.png" alt="Bluesea Logo">
    </header>
    <main class="main-container">
        <div class="columns">
            <div class="left-column">
                <div class="steps-indicator">
                    <div class="step"></div>
                    <div class="step"></div>
                    <div class="step active"></div>
                </div>
            </div>
            <div class="right-column">
                <div class="box">
                    <h1>Vielen Dank für Ihre Anmeldung!</h1>
                    <p>Ihre Daten wurden erfolgreich gespeichert.</p>
                    <!-- Benutzer Daten werden zurückgegeben als Überprüfung -->
                    <div class="user-angaben">
                        <p><strong>Vorname, Name:</strong> <?= htmlspecialchars($_SESSION['user_data']['first_name']) ?> <?= htmlspecialchars($_SESSION['user_data']['last_name']) ?></p>
                        <p><strong>Emailadresse:</strong> <?= htmlspecialchars($_SESSION['user_data']['email']) ?></p>
                        <p><strong>Wunschdatum:</strong> <?= htmlspecialchars($_SESSION['desired_date']) ?></p>
                    </div>
                    <a class="button-primary" href="index.php">Zur Startseite</a>
                </div>
            </div>
        </div>
        <footer class="sticky-footer">
            <div class="footer-content">
                <h3>Modul 307 – Webformular realisieren</h3>
                <p>S-MMA23aL – Lia Dittli</p>
                <a href="https://disclaimer.bbzwinf.ch/">Disclaimer BBZW Sursee</a><br>
                <a href="assets/Bluesea_Broschuere.pdf">Broschüre herunterladen</a>
            </div>
        </footer>
    </main>
</body>