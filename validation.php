<?php
session_start();

$errors = [];

// ERRORMELDUNGEN

function validate_text_field(string $value, int $max_length): string
{
    $value = trim($value);
    if ($value === '') {
        return 'Bitte geben Sie ihr Vor-/Nachname ein.';
    }
    if (mb_strlen($value) > $max_length) {
        return 'Die Eingabe ist zu lang.';
    }
    return '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // bei den ersten Beiden if Statments wurde KI zur Hilfe genommen
    $error = validate_text_field($_POST['first_name'] ?? '', 50);
    if ($error) $errors['first_name'] = $error;

    $error = validate_text_field($_POST['last_name'] ?? '', 50);
    if ($error) $errors['last_name'] = $error;

    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $errors['email'] = 'Bitte geben Sie Ihre E-Mail-Adresse ein.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
    }
    // für die preg match Validierung wurde KI und W3schools zur Hilfe genommen
    $phone = trim($_POST['phone'] ?? '');
    if ($phone === '') {
        $errors['phone'] = 'Bitte geben Sie Ihre Telefonnummer ein.';
    } elseif (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) {
        $errors['phone'] = 'Bitte geben Sie eine gültige Telefonnummer ein.';
    }

    $birthdate = $_POST['birthdate'] ?? '';
    if ($birthdate === '') {
        $errors['birthdate'] = 'Bitte geben Sie Ihr Geburtsdatum ein.';
    } else {
        $birth_timestamp = strtotime($birthdate);
        if ($birth_timestamp === false) {
            $errors['birthdate'] = 'Ungültiges Datum.';
        } elseif ($birth_timestamp > time()) {
            $errors['birthdate'] = 'Geburtsdatum darf nicht in der Zukunft liegen.';
        }
    }

    // Passwort
    $password = $_POST['user_password'] ?? '';
    if ($password === '') {
        $errors['user_password'] = 'Bitte geben Sie ein Passwort ein.';
    } elseif (!preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}/', $password)) {
        $errors['user_password'] = 'Das Passwort muss mindestens 8 Zeichen lang sein und Grossbuchstaben, Kleinbuchstaben, Zahl und Sonderzeichen enthalten.';
    }

    // Datei-Upload
    if (!isset($_FILES['user_photo']) || $_FILES['user_photo']['error'] !== UPLOAD_ERR_OK) {
        $errors['user_photo'] = 'Bitte laden Sie ein Foto von Ihnen hoch.';
    } else {
        $allowed_types = ['image/jpeg', 'image/png'];
        if (!in_array($_FILES['user_photo']['type'], $allowed_types)) {
            $errors['user_photo'] = 'Nur JPEG- oder PNG-Dateien sind erlaubt.';
        }
    }

    // AGB Checkbox
    if (!isset($_POST['terms'])) {
        $errors['terms'] = 'Bitte akzeptieren Sie die AGB.';
    }


    // Wenn Fehler vorhanden, Seite Persönliche Angaben erneut laden und alten Werten anzeigen
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header('Location: persoenliche_angaben.php');
        exit;
    }

    // Erfolgreich -> Daten speichern
    $_SESSION['user_data'] = [
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'birthdate' => $_POST['birthdate'],
    ];

    // KI wurde verwendet
    $_SESSION['desired_date'] = $_SESSION['form_data']['desired_date'] ?? 'Kein Datum gewählt';
    $_SESSION['form_complete'] = true;

    // Weiterleitung zur Erfolgsmeldung
    header('Location: success.php');
    exit;
}
