<?php
session_start();

// Fehler aus Session laden
$errors = $_SESSION['errors'] ?? [];

// Alte Werte aus Session laden
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

$min_date = date('Y-m-d', strtotime('+14 days'));
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expedition auswählen</title>
    <link rel="stylesheet" href="https://use.typekit.net/zxu3ayr.css">
    <link href="style.css" rel="stylesheet">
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
                    <div class="step active"></div>
                    <div class="step"></div>
                    <div class="step"></div>
                </div>
                <h1>Schritt 1: Expedition auswählen</h1>
            </div>
            <div class="right-column">
                <form class="box" action="save_expeditioninfos.php" method="POST" autocomplete="on" novalidate>
                    <!-- für die Selecteingabefeld wurde KI als Hilfe verwendet !-->
                    <label for="expedition-type">Expedition:</label>
                    <select id="expedition-type" name="expedition_type" required>
                        <option value="">Bitte wählen</option>
                        <option value="korallenriff" <?= ($old['expedition_type'] ?? '') === 'korallenriff' ? 'selected' : '' ?>>Korallenriff-Mission</option>
                        <option value="plastikfrei" <?= ($old['expedition_type'] ?? '') === 'plastikfrei' ? 'selected' : '' ?>>Plastikfreies Meer</option>
                        <option value="schildkroete" <?= ($old['expedition_type'] ?? '') === 'schildkroete' ? 'selected' : '' ?>>Schildkrötenschutz</option>
                        <option value="artenvielfalt" <?= ($old['expedition_type'] ?? '') === 'artenvielfalt' ? 'selected' : '' ?>>Artenvielfalt schützen</option>
                        <option value="jugend" <?= ($old['expedition_type'] ?? '') === 'jugend' ? 'selected' : '' ?>>Jugend für Umwelt</option>
                    </select>
                    <?php if (isset($errors['expedition_type'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['expedition_type']) ?></div>
                    <?php endif; ?>

                    <label for="location">Standort:</label>
                    <select id="location" name="location" required>
                        <option value="">Bitte wählen</option>
                        <option value="amazonas" <?= ($old['location'] ?? '') === 'amazonas' ? 'selected' : '' ?>>Amazonas, Brasilien</option>
                        <option value="bali" <?= ($old['location'] ?? '') === 'bali' ? 'selected' : '' ?>>Bali, Indonesien</option>
                        <option value="kap-verde" <?= ($old['location'] ?? '') === 'kap-verde' ? 'selected' : '' ?>>Kap Verde, Afrika</option>
                        <option value="great-barrier-reef" <?= ($old['location'] ?? '') === 'great-barrier-reef' ? 'selected' : '' ?>>Great Barrier Reef, Australien</option>
                        <option value="arktis" <?= ($old['location'] ?? '') === 'arktis' ? 'selected' : '' ?>>Spitzbergen, Arktis</option>
                    </select>
                    <?php if (isset($errors['location'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['location']) ?></div>
                    <?php endif; ?>

                    <!-- radio buttons zur Auswahl ob Einzelperson oder Gruppe die Expedition buchen !-->
                    <p>Gruppe oder privat?</p>
                    <div class="radio-group">
                        <input type="radio" id="group" name="group" value="gruppe" <?= ($old['group'] ?? '') === 'gruppe' ? 'checked' : '' ?> required>
                        <label for="group">Gruppe</label>

                        <input type="radio" id="privat" name="group" value="privat" <?= ($old['group'] ?? '') === 'privat' ? 'checked' : '' ?>>
                        <label for="privat">Einzelperson</label>
                    </div>
                    <?php if (isset($errors['group'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['group']) ?></div>
                    <?php endif; ?>

                    <div id="participants-wrapper" style="<?= ($old['group'] ?? '') === 'gruppe' ? 'display:block;' : 'display:none;' ?>">
                        <label for="participants">Anzahl Teilnehmer*innen (1–20):</label>
                        <input type="number" id="participants" name="participants" min="1" max="20" value="<?= htmlspecialchars($old['participants'] ?? '') ?>">
                        <?php if (isset($errors['participants'])): ?>
                            <div class="error"><?= htmlspecialchars($errors['participants']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Wunschdatum für Expedition wird hier ausgewählt -->
                    <label for="desired-date">Wunschdatum:</label>
                    <input type="date" id="desired-date" name="desired_date" required min="<?= $min_date ?>" value="<?= htmlspecialchars($old['desired_date'] ?? '') ?>">
                    <?php if (isset($errors['desired_date'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['desired_date']) ?></div>
                    <?php endif; ?>

                    <label for="comment">Kommentar (optional):</label><br>
                    <textarea id="comment" name="comment" maxlength="300" rows="3" cols="40"><?= htmlspecialchars($old['comment'] ?? '') ?></textarea>

                    <div class="button-wrapper">
                        <a class="button-primary" href="index.php">Zurück</a>
                        <input class="button-primary" type="submit" value="Weiter zu den persönlichen Angaben">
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
    <script src="erweiterte_funktionen.js" defer></script>
</body>

</html>