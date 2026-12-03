<?php
/* Szabadnapok kijelölése és törlése */

require_once __DIR__ . '/../felhasznalo/auth.php';

if (!admin_e()) {
    header('Location: /index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ervenyes()) {
    $_SESSION['admin_hiba'] = 'Érvénytelen kérés.';
    header('Location: /admin.php#tab-szabadsag');
    exit;
}

require_once __DIR__ . '/../db.php';
date_default_timezone_set('Europe/Budapest');

$action = $_POST['action'] ?? '';


 // Hibaüzenettel visszairányít a Szabadság fülre.
 
function szabadsag_hiba(string $uzenet): void
{
    $_SESSION['admin_hiba'] = $uzenet;
    header('Location: /admin.php#tab-szabadsag');
    exit;
}

// Időszak (vagy egyetlen nap) hozzáadása
if ($action === 'add_range') {
    $datum_tol = $_POST['datum_tol'] ?? '';
    $datum_ig  = $_POST['datum_ig'] ?? '';
    $megj      = trim($_POST['megjegyzes'] ?? '');

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $datum_tol) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $datum_ig)) {
        szabadsag_hiba('Érvénytelen dátum formátum.');
    }
    if (strtotime($datum_tol) > strtotime($datum_ig)) {
        szabadsag_hiba('A kezdő dátum nem lehet későbbi mint a végdátum.');
    }
    if (strtotime($datum_tol) <= strtotime('today')) {
        szabadsag_hiba('Csak jövőbeli dátumokat lehet kijelölni.');
    }

    $hozzaadva      = 0;
    $utkozes_napok  = [];   // ezeken a napokon már van foglalás
    $duplikat_napok = [];   // ezek már korábban is szabadnapok voltak

    $van_foglalas = $pdo->prepare('SELECT COUNT(*) FROM foglalasok WHERE DATE(kezdo_ido) = :datum');
    $beszuras     = $pdo->prepare('INSERT INTO szabadsag (datum, megjegyzes) VALUES (:datum, :megj)');

    // Napról napra végigmegyünk az időszakon
    for ($nap = strtotime($datum_tol); $nap <= strtotime($datum_ig); $nap = strtotime('+1 day', $nap)) {
        $datum = date('Y-m-d', $nap);

        $van_foglalas->execute([':datum' => $datum]);
        if ($van_foglalas->fetchColumn() > 0) {
            $utkozes_napok[] = date('m.d.', $nap);
            continue;
        }

        try {
            $beszuras->execute([':datum' => $datum, ':megj' => $megj ?: null]);
            $hozzaadva++;
        } catch (PDOException $e) {
            // A datum oszlop egyedi, így a már kijelölt nap ismételt beszúrása hibát ad
            if (str_contains($e->getMessage(), 'Duplicate')) {
                $duplikat_napok[] = date('m.d.', $nap);
            }
        }
    }

    // Összefoglaló üzenet az eredményről
    $uzenetek = [];
    if ($hozzaadva > 0) {
        $uzenetek[] = "{$hozzaadva} szabadnap sikeresen hozzáadva.";
    }
    if ($utkozes_napok) {
        $uzenetek[] = 'Foglalás miatt kihagyva: ' . implode(', ', $utkozes_napok);
    }
    if ($duplikat_napok) {
        $uzenetek[] = 'Már be volt jelölve: ' . implode(', ', $duplikat_napok);
    }

    if ($hozzaadva > 0) {
        $_SESSION['admin_uzenet'] = implode(' | ', $uzenetek);
    } else {
        $_SESSION['admin_hiba'] = implode(' | ', $uzenetek) ?: 'Nem sikerült szabadnapot hozzáadni.';
    }
}

// Szabadnap törlése 
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare('DELETE FROM szabadsag WHERE id = :id')->execute([':id' => $id]);
        $_SESSION['admin_uzenet'] = 'Szabadnap törölve.';
    }
}

header('Location: /admin.php#tab-szabadsag');
exit;
