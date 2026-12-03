<?php
/* A bejelentkezett felhasználó saját foglalásai */


require_once __DIR__ . '/php/felhasznalo/auth.php';
require_once __DIR__ . '/php/db.php';
date_default_timezone_set('Europe/Budapest');

bejelentkezes_kell();   // nem bejelentkezett látogatót a bejelentkezési oldalra küld

$user  = aktualis_felhasznalo();
$oldal = 'foglalasaim';

// Közelgő foglalások
$stmt = $pdo->prepare(
    'SELECT id, kezdo_ido, befejezo_ido FROM foglalasok
     WHERE user_id = :uid AND kezdo_ido > NOW()
     ORDER BY kezdo_ido ASC'
);
$stmt->execute([':uid' => $user['id']]);
$jovobeli = $stmt->fetchAll();

// Az utolsó 10 korábbi foglalás, a legutóbbival kezdve
$stmt = $pdo->prepare(
    'SELECT id, kezdo_ido, befejezo_ido FROM foglalasok
     WHERE user_id = :uid AND kezdo_ido <= NOW()
     ORDER BY kezdo_ido DESC
     LIMIT 10'
);
$stmt->execute([':uid' => $user['id']]);
$multbeli = $stmt->fetchAll();

$nap_nevek = ['Vasárnap','Hétfő','Kedd','Szerda','Csütörtök','Péntek','Szombat'];
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <?php include __DIR__ . '/php/head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/php/navbar.php'; ?>

<main class="foglalasaim-main">
    <div class="container-fluid">
        <div class="foglalasaim-header">
            <h1 class="foglalasaim-title">Foglalásaim</h1>
            <p class="foglalasaim-subtitle">Üdv, <?= htmlspecialchars($user['nev']) ?>!</p>
        </div>

        <div class="foglalasaim-section">
            <h2 class="section-title">Közelgő időpontjaim</h2>
            <?php if (!empty($jovobeli)): ?>
                <div class="foglalasaim-cards">
                    <?php foreach ($jovobeli as $f): ?>
                        <?php
                            $kezdes = strtotime($f['kezdo_ido']);
                            $nap_nev = $nap_nevek[date('w', $kezdes)];
                        ?>
                        <div class="foglalas-card foglalas-card-upcoming">
                            <div class="foglalas-card-date">
                                <span class="fc-day"><?= date('d', $kezdes) ?></span>
                                <span class="fc-month"><?= date('M', $kezdes) ?></span>
                            </div>
                            <div class="foglalas-card-info">
                                <span class="fc-dayname"><?= $nap_nev ?></span>
                                <span class="fc-time"><?= date('H:i', $kezdes) ?> – <?= date('H:i', strtotime($f['befejezo_ido'])) ?></span>
                            </div>
                            <div class="foglalas-card-status">
                                <span class="badge badge-approved">Aktív</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-message">
                    Nincs közelgő foglalásod.
                    <a href="/foglalas.php" class="btn-primary" style="margin-top:16px;display:inline-block;">Foglalj időpontot!</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($multbeli)): ?>
        <div class="foglalasaim-section">
            <h2 class="section-title">Korábbi foglalásaim</h2>
            <div class="foglalasaim-cards">
                <?php foreach ($multbeli as $f): ?>
                    <?php $kezdes = strtotime($f['kezdo_ido']); ?>
                    <div class="foglalas-card foglalas-card-past">
                        <div class="foglalas-card-date">
                            <span class="fc-day"><?= date('d', $kezdes) ?></span>
                            <span class="fc-month"><?= date('M', $kezdes) ?></span>
                        </div>
                        <div class="foglalas-card-info">
                            <span class="fc-dayname"><?= date('Y.m.d', $kezdes) ?></span>
                            <span class="fc-time"><?= date('H:i', $kezdes) ?> – <?= date('H:i', strtotime($f['befejezo_ido'])) ?></span>
                        </div>
                        <div class="foglalas-card-status">
                            <span class="badge badge-past">Lejárt</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
