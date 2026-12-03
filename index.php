<?php
/* Kezdőlap */


require_once __DIR__ . '/php/felhasznalo/auth.php';

$oldal  = 'kezdolap';
$uzenet = flash_uzenet('uzenet');
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<?php include __DIR__ . "/php/head.php"; ?>
</head>
<body class="home-bg">
<?php include __DIR__ . "/php/navbar.php"; ?>
<main>
    <?php if ($uzenet): ?>
        <div class="flash-message"><?= htmlspecialchars($uzenet) ?></div>
    <?php endif; ?>

    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <img class="hero-logo" src="/img/logo_feher1.png" alt="Legends Fodrászat">
            <p class="hero-motto">Frekventált helyen, kifinomult és barátságos környezetben várja Önt modern, elegáns szalonunk, ahol frizuráját a legmagasabb szinten gondozzuk!</p>
            <a class="hero-cta" href="/foglalas.php">Foglalj időpontot</a>
        </div>
    </section>

    <section class="home-section">
        <div class="home-features">
            <div class="home-feature">
                <h3>Professzionális hajvágás</h3>
                <p>Férfi, női és gyermek hajvágás, a legújabb trendek szerint.</p>
            </div>
            <div class="home-feature">
                <h3>Szakáll & borotválás</h3>
                <p>Precíz szakállformázás és klasszikus borotválás.</p>
            </div>
            <div class="home-feature">
                <h3>Modern szalon</h3>
                <p>Kényelmes, klimatizált környezet prémium termékekkel.</p>
            </div>
        </div>
    </section>

    <section class="home-contact-section">
        <div class="home-contact-inner">
            <h2>Látogass el hozzánk!</h2>
            <p class="home-contact-desc">Várunk szeretettel szalonunkban – foglalj időpontot vagy vedd fel velünk a kapcsolatot!</p>
            <a class="home-contact-btn" href="/kapcsolat.php">Kapcsolat</a>
        </div>
    </section>
</main>
<?php include __DIR__ . "/php/footer.php"; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
