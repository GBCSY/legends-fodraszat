<?php
/* Regisztrációs űrlap */

require_once __DIR__ . '/php/felhasznalo/auth.php';

if (be_van_jelentkezve()) {
    header('Location: /index.php');
    exit;
}

$oldal  = 'regisztracio';
$hibak  = flash_hibak('reg_hibak');
$uzenet = flash_uzenet('uzenet');
$adat   = $_SESSION['reg_adat'] ?? [];   // a hibás beküldéskor megadott adatok
unset($_SESSION['reg_adat']);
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
                <p class="auth-title">Regisztráció</p>

                <p class="auth-notice">A regisztráció után az admin jóváhagyása szükséges az időpontfoglaláshoz.</p>

                <?php if ($uzenet): ?>
                    <div class="auth-siker"><?= htmlspecialchars($uzenet) ?></div>
                <?php endif; ?>

                <?php if (!empty($hibak)): ?>
                    <div class="auth-hiba-box">
                        <?php foreach ($hibak as $hiba): ?>
                            <p class="auth-hiba"><?= htmlspecialchars($hiba) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form class="auth-form" action="/php/felhasznalo/regisztracio.php" method="post" novalidate>
                    <?= csrf_token_mezo() ?>

                    <label for="nev">Teljes név:</label>
                    <input type="text" id="nev" name="nev" maxlength="100"
                           value="<?= htmlspecialchars($adat['nev'] ?? '') ?>" required autocomplete="name">

                    <label for="email">E-mail cím:</label>
                    <input type="email" id="email" name="email" maxlength="150"
                           value="<?= htmlspecialchars($adat['email'] ?? '') ?>" required autocomplete="email">

                    <label for="telefon">Telefonszám:</label>
                    <input type="tel" id="telefon" name="telefon" maxlength="20"
                           placeholder="+36 70 123 4567"
                           value="<?= htmlspecialchars($adat['telefon'] ?? '') ?>" required autocomplete="tel">

                    <label for="jelszo">Jelszó:</label>
                    <div class="jelszo-wrap">
                        <input type="password" id="jelszo" name="jelszo" minlength="8" required autocomplete="new-password">
                        <button type="button" class="jelszo-toggle" onclick="jelszoToggle('jelszo', this)" aria-label="Jelszó megjelenítése"></button>
                    </div>
                    <p class="jelszo-info">Min. 8 karakter, kis- és nagybetű, szám.</p>
                    <div id="jelszo-ero" class="jelszo-ero"></div>

                    <label for="jelszo_megerosites">Jelszó megerősítése:</label>
                    <div class="jelszo-wrap">
                        <input type="password" id="jelszo_megerosites" name="jelszo_megerosites" minlength="8" required autocomplete="new-password">
                        <button type="button" class="jelszo-toggle" onclick="jelszoToggle('jelszo_megerosites', this)" aria-label="Jelszó megjelenítése"></button>
                    </div>
                    <div id="jelszo-egyezik" class="jelszo-ero"></div>

                    <label class="checkbox-label">
                        <input type="checkbox" name="aszf_elfogad" required>
                        Elolvastam és elfogadom az <a href="/aszf.php" target="_blank">ÁSZF</a>-et és az <a href="/adatkezeles.php" target="_blank">Adatkezelési tájékoztatót</a>.
                    </label>

                    <button class="btn-primary btn-lg" type="submit">Regisztráció</button>
                </form>

                <p class="auth-link">Már van fiókod? <a href="/bejelentkezes.php">Jelentkezz be!</a></p>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
<script src="/js/jelszo.js"></script>
<script>
document.getElementById('jelszo').addEventListener('input', function () {
    const val = this.value;
    const ero = document.getElementById('jelszo-ero');
    let szint = 0;
    if (val.length >= 8)          szint++;
    if (/[A-Z]/.test(val))        szint++;
    if (/[a-z]/.test(val))        szint++;
    if (/[0-9]/.test(val))        szint++;
    if (/[^A-Za-z0-9]/.test(val)) szint++;
    const szoveg = ['', 'Gyenge', 'Gyenge', 'Közepes', 'Erős', 'Nagyon erős'];
    const szin   = ['', '#e74c3c', '#e74c3c', '#f39c12', '#27ae60', '#1abc9c'];
    ero.textContent = val.length ? 'Jelszó erőssége: ' + szoveg[szint] : '';
    ero.style.color = szin[szint];
});

document.getElementById('jelszo_megerosites').addEventListener('input', function () {
    const p1 = document.getElementById('jelszo').value;
    const el = document.getElementById('jelszo-egyezik');
    if (!this.value) { el.textContent = ''; return; }
    if (this.value === p1) {
        el.textContent = 'A jelszavak egyeznek';
        el.style.color = '#27ae60';
    } else {
        el.textContent = 'A jelszavak nem egyeznek';
        el.style.color = '#e74c3c';
    }
});

</script>
</body>
</html>
