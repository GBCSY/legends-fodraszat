<?php
/* Új jelszó beállítása az e-mailben kapott linkkel */

require_once __DIR__ . '/php/felhasznalo/auth.php';
require_once __DIR__ . '/php/db.php';
date_default_timezone_set('Europe/Budapest');

$oldal = 'bejelentkezes';
$token = $_GET['token'] ?? $_POST['token'] ?? '';
$hiba  = flash_uzenet('reset_form_hiba');
$reset = false;

// A token ellenőrzése
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $stmt = $pdo->prepare(
        'SELECT * FROM password_resets WHERE token = :token AND felhasznalt = 0 AND lejar > NOW() LIMIT 1'
    );
    $stmt->execute([':token' => $token]);
    $reset = $stmt->fetch();
}
$token_ervenyes = (bool)$reset;


// Hibaüzenettel visszairányít ugyanerre az oldalra.

function reset_hiba(string $uzenet, string $token): void
{
    $_SESSION['reset_form_hiba'] = $uzenet;
    header('Location: /jelszo_reset.php?token=' . urlencode($token));
    exit;
}

// Az új jelszó mentése
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token !== '') {
    if (!csrf_ervenyes()) {
        reset_hiba('Érvénytelen kérés.', $token);
    }
    if (!$token_ervenyes) {
        reset_hiba('A link lejárt vagy már használva lett.', $token);
    }

    $jelszo  = $_POST['jelszo'] ?? '';
    $jelszo2 = $_POST['jelszo_megerosites'] ?? '';

    // Ugyanazok a jelszószabályok, mint a regisztrációnál
    $hibak = [];
    if (strlen($jelszo) < 8)                 $hibak[] = 'A jelszónak legalább 8 karakter hosszúnak kell lennie.';
    elseif (!preg_match('/[A-Z]/', $jelszo)) $hibak[] = 'Legalább egy nagybetű szükséges.';
    elseif (!preg_match('/[a-z]/', $jelszo)) $hibak[] = 'Legalább egy kisbetű szükséges.';
    elseif (!preg_match('/[0-9]/', $jelszo)) $hibak[] = 'Legalább egy szám szükséges.';
    if ($jelszo !== $jelszo2)                $hibak[] = 'A két jelszó nem egyezik.';

    if ($hibak) {
        reset_hiba(implode(' ', $hibak), $token);
    }

    $pdo->prepare('UPDATE users SET jelszo_hash = :hash WHERE email = :email')
        ->execute([':hash' => password_hash($jelszo, PASSWORD_BCRYPT, ['cost' => 12]), ':email' => $reset['email']]);

    // A token felhasználtnak jelölése
    $pdo->prepare('UPDATE password_resets SET felhasznalt = 1 WHERE id = :id')
        ->execute([':id' => $reset['id']]);

    $_SESSION['uzenet'] = 'Jelszavad sikeresen megváltozott! Most már bejelentkezhetsz.';
    header('Location: /bejelentkezes.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <?php include __DIR__ . '/php/head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/php/navbar.php'; ?>
<main>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="auth-box">
                <?php if (!$token_ervenyes): ?>
                    <p class="auth-title">Érvénytelen link</p>
                    <div class="auth-hiba-box">
                        <p class="auth-hiba">Ez a jelszó visszaállítási link lejárt vagy már használva lett.</p>
                    </div>
                    <p class="auth-link"><a href="/elfelejtett_jelszo.php">Kérj új linket</a></p>
                <?php else: ?>
                    <p class="auth-title">Új jelszó beállítása</p>

                    <?php if ($hiba): ?>
                        <div class="auth-hiba-box"><p class="auth-hiba"><?= htmlspecialchars($hiba) ?></p></div>
                    <?php endif; ?>

                    <form class="auth-form" method="post" novalidate>
                        <?= csrf_token_mezo() ?>
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                        <label for="jelszo">Új jelszó:</label>
                        <div class="jelszo-wrap">
                            <input type="password" id="jelszo" name="jelszo" minlength="8" required autocomplete="new-password">
                            <button type="button" class="jelszo-toggle" onclick="jelszoToggle('jelszo', this)" aria-label="Jelszó megjelenítése"></button>
                        </div>
                        <p class="jelszo-info">Min. 8 karakter, kis- és nagybetű, szám.</p>

                        <label for="jelszo_megerosites">Jelszó megerősítése:</label>
                        <div class="jelszo-wrap">
                            <input type="password" id="jelszo_megerosites" name="jelszo_megerosites" minlength="8" required autocomplete="new-password">
                            <button type="button" class="jelszo-toggle" onclick="jelszoToggle('jelszo_megerosites', this)" aria-label="Jelszó megjelenítése"></button>
                        </div>

                        <button class="btn-primary btn-lg" type="submit">Jelszó mentése</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
<script src="/js/jelszo.js"></script>
</body>
</html>
