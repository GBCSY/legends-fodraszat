<?php
/* Jelszó-visszaállító link kérése */

require_once __DIR__ . '/auth.php';
date_default_timezone_set('Europe/Budapest');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ervenyes()) {
    $_SESSION['reset_hiba'] = 'Érvénytelen kérés.';
    header('Location: /elfelejtett_jelszo.php');
    exit;
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../email.php';

$email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['reset_hiba'] = 'Érvénytelen email cím.';
    header('Location: /elfelejtett_jelszo.php');
    exit;
}

// Ugyanaz az üzenet létező és nem létező cím esetén is
$_SESSION['reset_siker'] = 'Ha ez az email cím regisztrálva van, hamarosan kapsz egy linket a jelszó visszaállításához.';

$stmt = $pdo->prepare('SELECT nev, email FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if ($user) {
    // Véletlen, 64 karakteres token, 30 perc érvényességgel
    $token = bin2hex(random_bytes(32));
    $lejar = date('Y-m-d H:i:s', strtotime('+30 minutes'));

    // A korábbi tokenek törlése, hogy mindig csak a legutolsó link működjön
    $pdo->prepare('DELETE FROM password_resets WHERE email = :email')->execute([':email' => $email]);
    $pdo->prepare('INSERT INTO password_resets (email, token, lejar) VALUES (:email, :token, :lejar)')
        ->execute([':email' => $email, ':token' => $token, ':lejar' => $lejar]);

    $link = SITE_URL . '/jelszo_reset.php?token=' . $token;

    email_kuldes($user['email'], 'Jelszó visszaállítás – Legends Fodrászat', "
        <p style='font-size: 16px;'>Kedves <strong>{$user['nev']}</strong>!</p>
        <p>Jelszó visszaállítási kérelmet kaptunk a fiókodhoz.</p>
        <p>Kattints az alábbi gombra az új jelszó beállításához:</p>
        <div style='text-align: center; margin: 24px 0;'>
            <a href='{$link}' style='display: inline-block; background: #c9a84c; color: #1a1a1a; padding: 14px 36px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 16px;'>Jelszó visszaállítása</a>
        </div>
        <p style='color: #888; font-size: 13px;'>A link 30 percig érvényes. Ha nem te kérted a visszaállítást, hagyd figyelmen kívül ezt az emailt.</p>
        <p style='color: #aaa; font-size: 11px; margin-top: 20px;'>Ha a gomb nem működik, másold be ezt a linket a böngésződbe:<br>{$link}</p>");
}

header('Location: /elfelejtett_jelszo.php');
exit;
