<?php
/* Felső navigációs sáv */

require_once __DIR__ . '/felhasznalo/auth.php';

$be_van_jelentkezve = be_van_jelentkezve();
$felhasznalo_nev    = $be_van_jelentkezve ? htmlspecialchars($_SESSION['user_nev'] ?? '') : '';
$is_admin           = admin_e();
$is_approved        = jovahagyott_e();
?>
<nav class="navbar">
    <div class="navbar-container">
        <a href="/index.php" class="navbar-logo">
            <img src="/img/logo_feher1.png" alt="Legends" class="navbar-logo-img">
        </a>

        <ul class="nav-center" id="nav-center">
            <li><a href="/index.php"     <?= ($oldal ?? '') === 'kezdolap'  ? 'class="nav-aktiv"' : '' ?>>Kezdőlap</a></li>
            <li><a href="/foglalas.php"  <?= ($oldal ?? '') === 'foglalas'  ? 'class="nav-aktiv"' : '' ?>>Foglalás</a></li>
            <li><a href="/rolunk.php"    <?= ($oldal ?? '') === 'rolunk'    ? 'class="nav-aktiv"' : '' ?>>Rólunk</a></li>
            <li><a href="/arlista.php"   <?= ($oldal ?? '') === 'arlista'   ? 'class="nav-aktiv"' : '' ?>>Árlista</a></li>
            <li><a href="/kapcsolat.php" <?= ($oldal ?? '') === 'kapcsolat' ? 'class="nav-aktiv"' : '' ?>>Kapcsolat</a></li>
        </ul>

        <button class="user-menu-toggle" id="user-menu-toggle" aria-label="Felhasználói menü">
            <span class="umt-bar"></span>
            <span class="umt-bar"></span>
            <span class="umt-bar"></span>
        </button>

        <div class="user-dropdown" id="user-dropdown">
            <?php if ($be_van_jelentkezve): ?>
                <div class="ud-header">
                    <span class="ud-nev"><?= $felhasznalo_nev ?></span>
                    <?php if (!$is_approved && !$is_admin): ?>
                        <span class="badge-pending-nav">Jóváhagyásra vár</span>
                    <?php endif; ?>
                </div>
                <a href="/foglalasaim.php" class="ud-link <?= ($oldal ?? '') === 'foglalasaim' ? 'ud-aktiv' : '' ?>">Foglalásaim</a>
                <?php if ($is_admin): ?>
                    <a href="/admin.php" class="ud-link ud-admin <?= ($oldal ?? '') === 'admin' ? 'ud-aktiv' : '' ?>">Admin Panel</a>
                <?php endif; ?>
                <div class="ud-divider"></div>
                <a href="/php/felhasznalo/kijelentkezes.php" class="ud-link ud-logout">Kijelentkezés</a>
            <?php else: ?>
                <a href="/bejelentkezes.php" class="ud-link">Bejelentkezés</a>
                <a href="/regisztracio.php" class="ud-link ud-reg">Regisztráció</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="mobile-overlay" id="mobile-overlay">
    <button class="mobile-close" id="mobile-close">✕</button>
    <ul class="mobile-nav">
        <li><a href="/index.php">Kezdőlap</a></li>
        <li><a href="/foglalas.php">Foglalás</a></li>
        <li><a href="/rolunk.php">Rólunk</a></li>
        <li><a href="/arlista.php">Árlista</a></li>
        <li><a href="/kapcsolat.php">Kapcsolat</a></li>
        <?php if ($be_van_jelentkezve): ?>
            <li class="mobile-divider"></li>
            <li><a href="/foglalasaim.php">Foglalásaim</a></li>
            <?php if ($is_admin): ?>
                <li><a href="/admin.php">Admin Panel</a></li>
            <?php endif; ?>
            <li><a href="/php/felhasznalo/kijelentkezes.php" class="mobile-logout">Kijelentkezés</a></li>
        <?php else: ?>
            <li class="mobile-divider"></li>
            <li><a href="/bejelentkezes.php">Bejelentkezés</a></li>
            <li><a href="/regisztracio.php">Regisztráció</a></li>
        <?php endif; ?>
    </ul>
</div>
