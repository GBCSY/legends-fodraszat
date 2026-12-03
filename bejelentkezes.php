<?php
/* Bejelentkezési űrlap */

require_once __DIR__ . '/php/felhasznalo/auth.php';

if (be_van_jelentkezve()) {
    header('Location: /index.php');
    exit;
}

$oldal  = 'bejelentkezes';
$hiba   = flash_uzenet('login_hiba');
$uzenet = flash_uzenet('uzenet');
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
                <p class="auth-title">Bejelentkezés</p>

                <?php if ($uzenet): ?>
                    <div class="auth-siker"><?= htmlspecialchars($uzenet) ?></div>
                <?php endif; ?>

                <?php if ($hiba): ?>
                    <div class="auth-hiba-box">
                        <p class="auth-hiba"><?= htmlspecialchars($hiba) ?></p>
                    </div>
                <?php endif; ?>

                <form class="auth-form" action="/php/felhasznalo/bejelentkezes.php" method="post" novalidate>
                    <?= csrf_token_mezo() ?>

                    <label for="email">E-mail cím:</label>
                    <input type="email" id="email" name="email" maxlength="150" required autocomplete="email">

                    <label for="jelszo">Jelszó:</label>
                    <div class="jelszo-wrap">
                        <input type="password" id="jelszo" name="jelszo" required autocomplete="current-password">
                        <button type="button" class="jelszo-toggle" onclick="jelszoToggle('jelszo', this)" aria-label="Jelszó megjelenítése"></button>
                    </div>

                    <button class="btn-primary btn-lg" type="submit">Bejelentkezés</button>
                </form>

                <p class="auth-link auth-forgot"><a href="/elfelejtett_jelszo.php">Elfelejtett jelszó?</a></p>
                <p class="auth-link">Még nincs fiókod? <a href="/regisztracio.php">Regisztrálj!</a></p>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
<script src="/js/jelszo.js"></script>
</body>
</html>
