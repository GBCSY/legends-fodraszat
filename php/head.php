<?php
/* Közös <head> tartalom */

$oldalCimek = [
    'kezdolap'     => 'Kezdőlap',
    'foglalas'     => 'Foglalás',
    'rolunk'       => 'Rólunk',
    'arlista'      => 'Árlista',
    'kapcsolat'    => 'Kapcsolat',
    'regisztracio' => 'Regisztráció',
    'bejelentkezes'=> 'Bejelentkezés',
    'admin'        => 'Admin',
    'foglalasaim'  => 'Foglalásaim',
];
// A böngészőfülön megjelenő cím
$aktualisCim = $oldalCimek[$oldal ?? ''] ?? '';
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legends Fodrászat<?= $aktualisCim ? " – {$aktualisCim}" : '' ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/modern.css">
    <link rel="stylesheet" href="/css/bootstrap.css">
    <?php if (($oldal ?? '') === 'foglalas'): ?>
        <link rel="stylesheet" href="/css/foglalas.css">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="/img/ollo.png">
