<?php
session_start();

// Fehler aus Session laden
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Alte Werte aus Session laden
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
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
                    <div class="step active"></div>
                    <div class="step"></div>
                </div>
                <h1>Schritt 2: Persönliche Angaben</h1>
            </div>

            <div class="right-column">
                <form class="box" action="validation.php" method="POST" enctype="multipart/form-data" autocomplete="on" novalidate>

                    <!-- Vorname wird eingegeben -->
                    <label for="first-name">Vorname:</label>
                    <input type="text" id="first-name" name="first_name" required maxlength="50" autofocus
                        value="<?= htmlspecialchars($old['first_name'] ?? '') ?>">
                    <?php if (isset($errors['first_name'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['first_name']) ?></div>
                    <?php endif; ?>

                    <br>
                    <!-- Nachname wird eingegeben -->
                    <label for="last-name">Nachname:</label>
                    <input type="text" id="last-name" name="last_name" required maxlength="50"
                        value="<?= htmlspecialchars($old['last_name'] ?? '') ?>">
                    <?php if (isset($errors['last_name'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['last_name']) ?></div>
                    <?php endif; ?>

                    <br>

                    <!-- Emailadresse wird eingegeben -->
                    <label for="email">E-Mail:</label>
                    <input type="email" id="email" name="email" required
                        value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                    <?php if (isset($errors['email'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
                    <?php endif; ?>

                    <br>
                    <!-- Telefonnummer wird eingegeben -->
                    <label for="phone">Telefonnummer:</label>
                    <input type="tel" id="phone" name="phone" required pattern="^\+?[0-9\s\-]{7,20}$"
                        value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
                    <?php if (isset($errors['phone'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['phone']) ?></div>
                    <?php endif; ?>

                    <br>
                    <!-- Geburtsdatum wird eingegeben -->
                    <label for="birthdate">Geburtsdatum:</label>
                    <input type="date" id="birthdate" name="birthdate" required
                        value="<?= htmlspecialchars($old['birthdate'] ?? '') ?>">
                    <?php if (isset($errors['birthdate'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['birthdate']) ?></div>
                    <?php endif; ?>

                    <br>
                    <!-- Passwort wird eingegeben -->
                    <label for="user-password">Passwort:</label>
                    <input type="password" id="user-password" name="user_password" required
                        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}">
                    <?php if (isset($errors['user_password'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['user_password']) ?></div>
                    <?php endif; ?>
                    <p>min. 8 Zeichen, Gross- und Kleinbuchstaben, Zahl, Sonderzeichen</p>

                    <br>
                    <!-- Foto upload -->
                    <label for="user-photo">Foto hochladen:</label>
                    <input type="file" id="user-photo" name="user_photo" accept="image/png, image/jpeg" required>
                    <?php if (isset($errors['user_photo'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['user_photo']) ?></div>
                    <?php endif; ?>

                    <br><br>
                    <!-- für Grid/Newsletter wurde KI zur Hilfe verwendet -->
                    <div class="checkbox-grid">
                        <div class="checkbox-column">
                            <input type="checkbox" id="terms" name="terms" required
                                <?= isset($old['terms']) ? 'checked' : '' ?>>

                            <input type="checkbox" id="newsletter" name="newsletter"
                                <?= isset($old['newsletter']) ? 'checked' : '' ?>>
                        </div>

                        <div class="label-column">
                            <label for="terms">Ich akzeptiere die AGB</label>
                            <?php if (isset($errors['terms'])): ?>
                                <div class="error"><?= htmlspecialchars($errors['terms']) ?></div>
                            <?php endif; ?>

                            <label for="newsletter">Newsletter abonnieren (optional)</label>
                        </div>
                    </div>

                    <br><br>
                    <div class="button-wrapper">
                        <a class="button-primary" href="index.php">Zurück</a>
                        <input type="submit" value="Anmeldung abschliessen">
                    </div>
                </form>
            </div>
        </div>
    </main>
    <footer class="sticky-footer">
        <div class="footer-content">
            <h3>Modul 307 – Webformular realisieren</h3>
            <p>S-MMA23aL – Lia Dittli</p>
            <a href="https://disclaimer.bbzwinf.ch/">Disclaimer BBZW Sursee</a><br>
            <a href="assets/Bluesea_Broschuere.pdf">Broschüre herunterladen</a>
        </div>
    </footer>
</body>

</html>