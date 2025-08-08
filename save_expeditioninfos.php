<?php
session_start();

$errors = [];

//ERORRMELDUNGEN Expeditionsseite
if (empty($_POST['expedition_type'])) {
    $errors['expedition_type'] = 'Bitte wählen Sie eine Expedition aus.';
}

if (empty($_POST['location'])) {
    $errors['location'] = 'Bitte wählen Sie einen Standort aus.';
}

if (empty($_POST['group'])) {
    $errors['group'] = 'Bitte wählen Sie Gruppe oder Einzelperson aus.';
}

if (isset($_POST['group']) && $_POST['group'] === 'gruppe') {
    $participants = $_POST['participants'] ?? '';
    if ($participants === '' || !is_numeric($participants) || $participants < 1 || $participants > 20) {
        $errors['participants'] = 'Bitte geben Sie eine Teilnehmerzahl zwischen 1 und 20 an.';
    }
}
// KI wurde zur Unterstützung verwendet, Datum darf erst 14 Tage in der Zukunft liegen
$min_date = new DateTime('now');
$min_date->modify('+14 days');
$desired_date = $_POST['desired_date'] ?? '';

if (empty($desired_date)) {
    $errors['desired_date'] = 'Bitte wählen Sie ein Wunschdatum.';
} else {
    $date_input = DateTime::createFromFormat('Y-m-d', $desired_date);
    if (!$date_input || $date_input < $min_date) {
        $errors['desired_date'] = 'Das Wunschdatum muss mindestens 14 Tage in der Zukunft liegen.';
    }
}

// Wenn Fehler vorhanden, Seite Expedition wählen erneut laden und alten Werten anzeigen
if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: exkursion_auswaehlen.php');
    exit;
}
// Erfolgreich -> Daten speichern
$_SESSION['form_data'] = [
    'expedition_type' => $_POST['expedition_type'],
    'location' => $_POST['location'],
    'group' => $_POST['group'],
    'participants' => $_POST['participants'] ?? null,
    'desired_date' => $_POST['desired_date'],
    'comment' => $_POST['comment'] ?? ''
];

// Weiter zur nächsten Seite
header('Location: persoenliche_angaben.php');
exit;
