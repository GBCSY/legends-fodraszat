<?php
/* Rólunk oldal */

require_once __DIR__ . '/php/felhasznalo/auth.php';

$oldal = 'rolunk';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<?php include __DIR__ . "/php/head.php"; ?>
</head>
<body class="rolunk-bg">
<?php include __DIR__ . "/php/navbar.php"; ?>
<main>
    <section class="rolunk-page-hero">
        <div class="rolunk-page-hero-overlay"></div>
        <div class="rolunk-page-hero-content">
            <p class="rolunk-cim">Rólunk</p>
            <img src="/img/logo_feher1.png" alt="Legends Fodrászat" class="rolunk-page-logo">
            <p class="rolunk-page-alcim">A hely, ahol az elegancia és a stílus találkozik!</p>
        </div>
    </section>

    <section class="rolunk-page-section">
        <div class="rolunk-page-inner">
            <p class="rolunk-page-lead">Új, modern fodrászszalonunkban szeretettel várjuk Önt, ahol a családias hangulat és a professzionális fodrászati szolgáltatások tökéletes harmóniát alkotnak. Szalonunk nem csupán egy hely, ahol frizurát vált, hanem egy tér, ahol feltöltődhet, megújulhat és megtalálhatja azt a stílust, amelyben igazán önmagára talál.</p>
        </div>
    </section>

    <section class="rolunk-page-section">
        <div class="rolunk-page-inner rolunk-page-cards">
            <div class="rolunk-page-card">
                <h3>Klimatizált környezet</h3>
                <p>Szalonunk minden részletét úgy alakítottuk ki, hogy kényelmesen és kellemesen érezze magát. Egész évben kellemes hőmérséklet várja.</p>
            </div>
            <div class="rolunk-page-card">
                <h3>Prémium termékek</h3>
                <p>Kizárólag magas minőségű, professzionális termékeket használunk, hogy haja mindig egészséges, fényes és könnyen kezelhető legyen.</p>
            </div>
            <div class="rolunk-page-card">
                <h3>Könnyű megközelítés</h3>
                <p>A város közepén található szalonunk könnyen megközelíthető, és vendégeink számára kényelmes parkolóhelyek állnak rendelkezésre.</p>
            </div>
        </div>
    </section>

    <section class="rolunk-page-section">
        <div class="rolunk-page-inner">
            <h2 class="rolunk-page-section-title">Galéria</h2>
            <div class="rolunk-page-galeria">
                <div class="rolunk-page-galeria-item"><img src="/img/galeria/1.jpg" alt="Legends Fodrászat belső"></div>
                <div class="rolunk-page-galeria-item"><img src="/img/galeria/2.jpg" alt="Legends Fodrászat eszközök"></div>
                <div class="rolunk-page-galeria-item"><img src="/img/galeria/3.jpg" alt="Legends Fodrászat kívülről"></div>
                <div class="rolunk-page-galeria-item"><img src="/img/galeria/4.jpg" alt="Legends Fodrászat dekoráció"></div>
            </div>
        </div>
    </section>

    <section class="rolunk-page-section rolunk-page-cta">
        <div class="rolunk-page-inner" style="text-align:center;">
            <h2 class="rolunk-page-section-title">Foglalj időpontot!</h2>
            <p style="color:var(--text-secondary);margin-bottom:24px;">Látogass el hozzánk és próbáld ki szolgáltatásainkat.</p>
            <a href="/foglalas.php" class="hero-cta">Időpontfoglalás</a>
        </div>
    </section>
</main>
<?php include __DIR__ . "/php/footer.php"; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
