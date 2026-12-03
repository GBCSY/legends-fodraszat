<?php
/* Nyilvános árlista oldal */


require_once __DIR__ . '/php/felhasznalo/auth.php';
require_once __DIR__ . '/php/db.php';

$oldal   = 'arlista';
$arlista = $pdo->query('SELECT nev, ar FROM arlista ORDER BY sorrend ASC, id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<?php include __DIR__ . "/php/head.php"; ?>
</head>
<body>
<?php include __DIR__ . "/php/navbar.php"; ?>
<main>
    <div class="arlista-hero">
        <div class="arlista-hero-content">
            <p class="rolunk-cim">Árlista</p>
            <img src="/img/logo_feher1.png" alt="Legends Fodrászat" class="arlista-logo">
            <div class="arlista-tabla">
                <?php foreach ($arlista as $tetel): ?>
                    <div class="ar-sor">
                        <span class="ar-nev"><?= htmlspecialchars($tetel['nev']) ?></span>
                        <span class="ar-vonal"></span>
                        <span class="ar-ertek"><?= number_format($tetel['ar'], 0, ',', ' ') ?> Ft</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . "/php/footer.php"; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
