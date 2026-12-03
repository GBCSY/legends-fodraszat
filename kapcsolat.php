<?php
/* Elérhetőségek és nyitvatartás */

require_once __DIR__ . '/php/felhasznalo/auth.php';

$oldal = 'kapcsolat';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<?php include __DIR__ . "/php/head.php"; ?>
</head>
<body>
<?php include __DIR__ . "/php/navbar.php"; ?>
<main>
    <div class="kapcsolat-hero">
        <div class="kapcsolat-hero-content">
            <p class="rolunk-cim">Kapcsolatfelvétel</p>
            <img src="/img/logo_feher1.png" alt="Legends" class="kapcsolat-logo">

            <div class="kapcsolat-cards">
                <a href="https://www.google.com/maps/place/Legends+Fodr%C3%A1szat/" target="_blank" class="kapcsolat-card">
                    <span class="kc-label">Cím</span>
                    <span class="kc-value">Komárom, Klapka György út 7, 2900</span>
                </a>

                <a href="tel:+36704113523" class="kapcsolat-card">
                    <span class="kc-label">Telefonszám</span>
                    <span class="kc-value">+36 70 411 3523</span>
                </a>

                <a href="https://www.instagram.com/legendsfodrasza/" target="_blank" class="kapcsolat-card">
                    <span class="kc-label">Instagram</span>
                    <span class="kc-value">@legendsfodrasza</span>
                </a>

                <a href="https://www.facebook.com/profile.php?id=100057238277932" target="_blank" class="kapcsolat-card">
                    <span class="kc-label">Facebook</span>
                    <span class="kc-value">Legends Fodrászat</span>
                </a>
            </div>

            <div class="kapcsolat-nyitvatartas">
                <h3>Nyitvatartás</h3>
                <div class="nyt-grid">
                    <span class="nyt-nap">Hétfő</span><span class="nyt-ido nyt-zarva">Zárva</span>
                    <span class="nyt-nap">Kedd</span><span class="nyt-ido nyt-zarva">Zárva</span>
                    <span class="nyt-nap">Szerda</span><span class="nyt-ido">08:00 – 17:30</span>
                    <span class="nyt-nap">Csütörtök</span><span class="nyt-ido">08:00 – 17:30</span>
                    <span class="nyt-nap">Péntek</span><span class="nyt-ido">08:00 – 17:30</span>
                    <span class="nyt-nap">Szombat</span><span class="nyt-ido">07:30 – 12:30</span>
                    <span class="nyt-nap">Vasárnap</span><span class="nyt-ido nyt-zarva">Zárva</span>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . "/php/footer.php"; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
