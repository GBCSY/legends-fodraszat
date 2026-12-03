<?php
/* A regisztrációs űrlap feldolgozása */

require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ervenyes()) {
    $_SESSION['reg_hibak'] = ['Érvénytelen kérés. Kérjük, töltsd újra az oldalt.'];
    header('Location: /regisztracio.php');
    exit;
}

require_once __DIR__ . '/../db.php';

// Bemeneti adatok tisztítása
$nev      = trim(htmlspecialchars($_POST['nev'] ?? '', ENT_QUOTES, 'UTF-8'));
$email    = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$telefon  = trim(preg_replace('/[^\d\+\s\-]/', '', $_POST['telefon'] ?? ''));   // csak számjegy, +, szóköz, kötőjel
$jelszo   = $_POST['jelszo'] ?? '';
$jelszo2  = $_POST['jelszo_megerosites'] ?? '';

// Ellenőrzés
$hibak = [];

if (mb_strlen($nev) < 2) {
    $hibak[] = 'A névnek legalább 2 karakter hosszúnak kell lennie.';
}
if (mb_strlen($nev) > 100) {
    $hibak[] = 'A név legfeljebb 100 karakter lehet.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $hibak[] = 'Érvénytelen e-mail cím formátum.';
}
if (strlen(preg_replace('/\D/', '', $telefon)) < 9) {
    $hibak[] = 'Érvényes telefonszámot adj meg (legalább 9 számjegy).';
}

// Jelszó
if (strlen($jelszo) < 8) {
    $hibak[] = 'A jelszónak legalább 8 karakter hosszúnak kell lennie.';
} elseif (!preg_match('/[A-Z]/', $jelszo)) {
    $hibak[] = 'A jelszónak tartalmaznia kell legalább egy nagybetűt.';
} elseif (!preg_match('/[a-z]/', $jelszo)) {
    $hibak[] = 'A jelszónak tartalmaznia kell legalább egy kisbetűt.';
} elseif (!preg_match('/[0-9]/', $jelszo)) {
    $hibak[] = 'A jelszónak tartalmaznia kell legalább egy számot.';
}

if ($jelszo !== $jelszo2) {
    $hibak[] = 'A két jelszó nem egyezik meg.';
}
if (empty($_POST['aszf_elfogad'])) {
    $hibak[] = 'Az ÁSZF és az Adatkezelési tájékoztató elfogadása kötelező.';
}

// Hiba esetén vissza az űrlapra
if ($hibak) {
    $_SESSION['reg_hibak'] = $hibak;
    $_SESSION['reg_adat']  = ['nev' => $nev, 'email' => $email, 'telefon' => $telefon];
    header('Location: /regisztracio.php');
    exit;
}

// Foglalt-e már az e-mail cím?
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);

if ($stmt->fetch()) {
    $_SESSION['reg_hibak'] = ['Ez az e-mail cím már regisztrálva van.'];
    $_SESSION['reg_adat']  = ['nev' => $nev, 'email' => ''];
    header('Location: /regisztracio.php');
    exit;
}

// Mentés
$pdo->prepare(
    'INSERT INTO users (nev, email, telefon, jelszo_hash) VALUES (:nev, :email, :telefon, :jelszo_hash)'
)->execute([
    ':nev'         => $nev,
    ':email'       => $email,
    ':telefon'     => $telefon,
    ':jelszo_hash' => password_hash($jelszo, PASSWORD_BCRYPT, ['cost' => 12]),
]);

// Automatikus bejelentkeztetés
session_regenerate_id(true);

$_SESSION['user_id']     = $pdo->lastInsertId();
$_SESSION['user_nev']    = $nev;
$_SESSION['user_email']  = $email;
$_SESSION['is_approved'] = 0;
$_SESSION['is_admin']    = 0;
$_SESSION['csrf_token']  = bin2hex(random_bytes(32));

$_SESSION['uzenet'] = 'Sikeres regisztráció! A fiókod jóváhagyásra vár az admin részéről. Addig is böngészheted az oldalt.';
header('Location: /index.php');
exit;
