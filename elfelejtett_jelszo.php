<?php
/* Jelszó-visszaállító link kérése */

require_once __DIR__ . '/php/felhasznalo/auth.php';

if (be_van_jelentkezve()) {
    header('Location: /index.php');
    exit;
}

$oldal = 'bejelentkezes';
$hiba  = flash_uzenet('reset_hiba');
$siker = flash_uzenet('reset_siker');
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
                <p class="auth-title">Elfelejtett jelszó</p>
                <p class="auth-notice">Add meg az email címedet, és küldünk egy linket a jelszó visszaállításához.</p>

                <?php if ($siker): ?>
                    <div class="auth-siker"><?= htmlspecialchars($siker) ?></div>
                <?php endif; ?>

                <?php if ($hiba): ?>
                    <div class="auth-hiba-box">
                        <p class="auth-hiba"><?= htmlspecialchars($hiba) ?></p>
                    </div>
                <?php endif; ?>

                <form class="auth-form" action="/php/felhasznalo/elfelejtett_jelszo.php" method="post" novalidate>
                    <?= csrf_token_mezo() ?>

                    <label for="email">E-mail cím:</label>
                    <input type="email" id="email" name="email" maxlength="150" required autocomplete="email">

                    <button class="btn-primary btn-lg" type="submit">Link küldése</button>
                </form>

                <p class="auth-link"><a href="/bejelentkezes.php">Vissza a bejelentkezéshez</a></p>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
