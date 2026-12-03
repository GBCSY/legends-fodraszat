<?php
/* A bejelentkezési űrlap feldolgozása */

require_once __DIR__ . '/auth.php';
date_default_timezone_set('Europe/Budapest');

// Csak POST kérést fogadunk, érvényes CSRF-tokennel
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ervenyes()) {
    $_SESSION['login_hiba'] = 'Érvénytelen kérés. Kérjük, töltsd újra az oldalt.';
    header('Location: /bejelentkezes.php');
    exit;
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/brute_force.php';

// Ki van-e tiltva ez az IP-cím?
$bf = bf_ellenorzes();
if ($bf['kitiltva']) {
    $ido = bf_ido_szoveg($bf['masodperc']);
    $_SESSION['login_hiba'] = "Túl sok sikertelen próbálkozás. Kérjük, próbáld újra {$ido} múlva.";
    header('Location: /bejelentkezes.php');
    exit;
}

// Bemeneti adatok
$email  = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$jelszo = $_POST['jelszo'] ?? '';

if ($email === '' || $jelszo === '') {
    $_SESSION['login_hiba'] = 'Kérjük, töltsd ki mindkét mezőt.';
    header('Location: /bejelentkezes.php');
    exit;
}

// Felhasználó keresése e-mail cím alapján
$stmt = $pdo->prepare(
    'SELECT id, nev, email, jelszo_hash, is_approved, is_admin FROM users WHERE email = :email LIMIT 1'
);
$stmt->execute([':email' => $email]);
$felhasznalo = $stmt->fetch();

// Jelszó ellenőrzése 
$dummy_hash = '$2y$12$2tM/FOdX9ZSjoYNDrS/a/.nY.JrapsTuXMfNhZSFhoKobc4uegzLC';
$hash       = $felhasznalo ? $felhasznalo['jelszo_hash'] : $dummy_hash;

if (!password_verify($jelszo, $hash) || !$felhasznalo) {
    bf_hibas_kiserlet($email);

    // Újraellenőrzés
    $bf = bf_ellenorzes();
    if ($bf['kitiltva']) {
        $ido = bf_ido_szoveg($bf['masodperc']);
        $_SESSION['login_hiba'] = "Túl sok sikertelen próbálkozás. Fiókod {$ido} időre zárolva.";
    } else {
        // Az utolsó két próbálkozás előtt figyelmeztetés
        $hatralevo = BF_MAX_PROBALKOZAS - $bf['probalkozas'];
        $_SESSION['login_hiba'] = ($hatralevo > 0 && $hatralevo <= 2)
            ? "Hibás e-mail cím vagy jelszó. Még {$hatralevo} próbálkozásod van a zárolás előtt."
            : 'Hibás e-mail cím vagy jelszó.';
    }
    header('Location: /bejelentkezes.php');
    exit;
}

// Sikeres bejelentkezés 
bf_sikeres_bejelentkezes();

// Új munkamenet-azonosító
session_regenerate_id(true);

$_SESSION['user_id']     = $felhasznalo['id'];
$_SESSION['user_nev']    = $felhasznalo['nev'];
$_SESSION['user_email']  = $felhasznalo['email'];
$_SESSION['is_approved'] = (int)$felhasznalo['is_approved'];
$_SESSION['is_admin']    = (int)$felhasznalo['is_admin'];
$_SESSION['csrf_token']  = bin2hex(random_bytes(32));   // új CSRF-token is

$pdo->prepare('UPDATE users SET utolso_belepes = NOW() WHERE id = :id')
    ->execute([':id' => $felhasznalo['id']]);

$_SESSION['uzenet'] = 'Sikeres bejelentkezés! Üdvözlünk, ' . htmlspecialchars($felhasznalo['nev']) . '!';

// Visszairányítás oda, ahonnan a bejelentkezésre küldtük
$cel = $_SESSION['redirect_after_login'] ?? '/index.php';
unset($_SESSION['redirect_after_login']);
header('Location: ' . $cel);
exit;
