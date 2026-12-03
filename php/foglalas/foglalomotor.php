<?php
/* A foglalási logika */

date_default_timezone_set('Europe/Budapest');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../email.php';
require_once __DIR__ . '/../felhasznalo/auth.php';
require_once __DIR__ . '/../utils/unnepnapok.php';

// A szalonban egy fodrász dolgozik, minden foglalás hozzá tartozik
$fix_fodrasz_id = 1;

// Nyitvatartás 
$nyitvatartas = [
    0 => null,                  // vasárnap
    1 => null,                  // hétfő
    2 => null,                  // kedd
    3 => ['08:00', '17:30'],    // szerda
    4 => ['08:00', '17:30'],    // csütörtök
    5 => ['08:00', '17:30'],    // péntek
    6 => ['07:30', '12:30'],    // szombat
];

// Ebédszünetek
$szunet_napok = [
    3 => ['12:00'],
    4 => ['12:00'],
    5 => ['12:00'],
];

$nap_nevek = [0 => 'Vasárnap', 1 => 'Hétfő', 2 => 'Kedd', 3 => 'Szerda', 4 => 'Csütörtök', 5 => 'Péntek', 6 => 'Szombat'];


// 30 perces idősávok
function general_idosavok(int $nap_szam, array $nyitvatartas, array $szunet = []): array
{
    if (empty($nyitvatartas[$nap_szam])) {
        return [];
    }

    [$nyitas, $zaras] = $nyitvatartas[$nap_szam];
    $aktualis    = strtotime("2000-01-01 {$nyitas}");
    $utolso_slot = strtotime("2000-01-01 {$zaras}") - 30 * 60;   // az utolsó sáv zárás előtt 30 perccel kezdődik
    $slotok      = [];

    while ($aktualis <= $utolso_slot) {
        $ido = date('H:i', $aktualis);
        if (!in_array($ido, $szunet)) {
            $slotok[] = $ido;
        }
        $aktualis += 30 * 60;
    }
    return $slotok;
}

// Foglalási határidő
$max_datum           = strtotime('+4 months');
$max_datum_formazott = date('Y-m-d', $max_datum);
$aktualis_datum      = date('Y-m-d');

// A bejelentkezett felhasználó és jóváhagyási állapota
$bejelentkezett_user = aktualis_felhasznalo();
$user_jovahagyott    = false;

if ($bejelentkezett_user) {
    $stmt = $pdo->prepare('SELECT is_approved FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $bejelentkezett_user['id']]);
    $sor = $stmt->fetch();
    $user_jovahagyott = $sor && (int)$sor['is_approved'] === 1;
}


// Hibaüzenet
 
function foglalas_hiba(string $uzenet): void
{
    $_SESSION['foglalas_hiba'] = $uzenet;
    header('Location: /foglalas.php');
    exit;
}

//  Foglalás feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Jogosultság
    if (!$bejelentkezett_user) {
        foglalas_hiba('Csak bejelentkezett felhasználók foglalhatnak időpontot.');
    }
    if (!$user_jovahagyott) {
        foglalas_hiba('A fiókod még nem lett jóváhagyva az admin által.');
    }

    $vendegnev        = trim(htmlspecialchars($bejelentkezett_user['nev'], ENT_QUOTES, 'UTF-8'));
    $datum            = $_POST['date'] ?? '';
    $kivalasztott_ido = $_POST['selected_time'] ?? '';

    // Formátum
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $datum)) {
        foglalas_hiba('Érvénytelen dátum formátum.');
    }
    if (!preg_match('/^\d{2}:\d{2}$/', $kivalasztott_ido)) {
        foglalas_hiba('Érvénytelen időpont formátum.');
    }

    // Nyitva van-e a szalon az adott napon?
    $nap_szam    = (int)date('w', strtotime($datum));
    $napi_slotok = general_idosavok($nap_szam, $nyitvatartas, $szunet_napok[$nap_szam] ?? []);

    if (empty($napi_slotok)) {
        foglalas_hiba($nap_nevek[$nap_szam] . ' napon zárva vagyunk.');
    }

    
    // Ünnepnapok
    $unnep_neve = unnepnap_e($datum);
    if ($unnep_neve !== false) {
        foglalas_hiba('Ezen a napon ünnepnap van (' . $unnep_neve . '), nem lehet foglalni.');
    }

    $stmt = $pdo->prepare('SELECT id FROM szabadsag WHERE datum = :datum LIMIT 1');
    $stmt->execute([':datum' => $datum]);
    if ($stmt->fetch()) {
        foglalas_hiba('Ezen a napon szabadnap van, nem lehet foglalni.');
    }

    if (!in_array($kivalasztott_ido, $napi_slotok)) {
        foglalas_hiba('A kiválasztott időpont nem esik a nyitvatartási időbe.');
    }

    // Időbeli korlátok
    $kezdo_ido    = $datum . ' ' . $kivalasztott_ido . ':00';
    $befejezo_ido = date('Y-m-d H:i:s', strtotime($kezdo_ido . ' +30 minutes'));

    if (strtotime($kezdo_ido) < time()) {
        foglalas_hiba('A foglalás nem lehet a múltban.');
    }
    if (strtotime($datum) > $max_datum) {
        foglalas_hiba('Maximum 4 hónapra előre lehet foglalni.');
    }

    // Ütközés
    $stmt = $pdo->prepare(
        'SELECT id FROM foglalasok
         WHERE fodrasz_id = :fodrasz_id
           AND kezdo_ido < :befejezo_ido
           AND befejezo_ido > :kezdo_ido'
    );
    $stmt->execute([':fodrasz_id' => $fix_fodrasz_id, ':kezdo_ido' => $kezdo_ido, ':befejezo_ido' => $befejezo_ido]);
    if ($stmt->fetch()) {
        foglalas_hiba('Ez az időpont már foglalt. Kérjük, válassz másikat.');
    }

    // Mentés
    $megjegyzes = admin_e() ? trim($_POST['megjegyzes'] ?? '') : '';

    $pdo->prepare(
        'INSERT INTO foglalasok (fodrasz_id, kezdo_ido, befejezo_ido, vendegnev, user_id, megjegyzes)
         VALUES (:fodrasz_id, :kezdo_ido, :befejezo_ido, :vendegnev, :user_id, :megjegyzes)'
    )->execute([
        ':fodrasz_id'   => $fix_fodrasz_id,
        ':kezdo_ido'    => $kezdo_ido,
        ':befejezo_ido' => $befejezo_ido,
        ':vendegnev'    => $vendegnev,
        ':user_id'      => $bejelentkezett_user['id'],
        ':megjegyzes'   => $megjegyzes !== '' ? $megjegyzes : null,
    ]);

    // Az átirányítás fejléce már most elkészül, az e-mail küldése utána történik
    header('Location: /foglalas.php?success=true');

    // Visszaigazoló e-mail
    $stmt = $pdo->prepare('SELECT email, nev FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $bejelentkezett_user['id']]);
    $cimzett = $stmt->fetch();

    if ($cimzett && !empty($cimzett['email'])) {
        $datum_szep = date('Y. m. d.', strtotime($datum));
        $nap_nev    = $nap_nevek[$nap_szam];

        // Naptárlinkek
        $ics_kezdes = date('Ymd', strtotime($datum)) . 'T' . str_replace(':', '', $kivalasztott_ido) . '00';
        $ics_vege   = date('Ymd\THis', strtotime($befejezo_ido));
        $gcal_url = 'https://www.google.com/calendar/render?action=TEMPLATE'
            . '&text=' . urlencode('Foglalás – Legends Fodrászat')
            . "&dates={$ics_kezdes}/{$ics_vege}"
            . '&details=' . urlencode("Időpontod van a Legends Fodrászatban.\nCím: Komárom, Klapka György út 7.\nTel: +36 70 411 3523")
            . '&location=' . urlencode('Legends Fodrászat, Komárom, Klapka György út 7, 2900')
            . '&ctz=Europe/Budapest';
        $ics_url = SITE_URL . '/ics.php?start=' . urlencode($kezdo_ido) . '&end=' . urlencode($befejezo_ido);

        email_kuldes($cimzett['email'], 'Foglalás visszaigazolás – Legends Fodrászat', "
            <p style='font-size: 16px;'>Kedves <strong>{$cimzett['nev']}</strong>!</p>
            <p>Foglalásod sikeresen rögzítettük. Íme a részletek:</p>
            <div style='background: white; border-left: 4px solid #c9a84c; padding: 16px; margin: 16px 0; border-radius: 4px;'>
                <p style='margin: 4px 0;'><strong>Dátum:</strong> {$datum_szep} ({$nap_nev})</p>
                <p style='margin: 4px 0;'><strong>Időpont:</strong> {$kivalasztott_ido}</p>
            </div>
            <p>Helyszín: <strong>Komárom, Klapka György út 7.</strong></p>
            <p style='color: #888; font-size: 13px; margin-bottom: 6px; text-align: center;'>Hozzáadás a naptáradhoz:</p>
            <div style='text-align: center; margin: 0 0 24px;'>
                <a href='{$gcal_url}' target='_blank' style='display: block; max-width: 260px; margin: 0 auto 8px; background: #c9a84c; color: #1a1a1a; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px;'>Google Naptár</a>
                <a href='{$ics_url}' style='display: block; max-width: 260px; margin: 0 auto; background: #f0ece4; color: #333; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; border: 1px solid #ddd;'>Apple / Outlook naptár</a>
            </div>
            <p style='color: #888; font-size: 13px; margin-top: 20px;'>Ha le szeretnéd mondani, kérjük vedd fel velünk a kapcsolatot: +36 70 411 3523</p>");
    }

    exit;
}
