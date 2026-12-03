<?php
/* Automatikus e-mail emlékeztető 24 órával a foglalás előtt
A Rackhost ütemezője (cron job) kétpercenként futtatja. Minden futáskor
megkeresi a következő 24 órába eső, még értesítés nélküli foglalásokat,
e-mailt küld a vendégnek, majd megjelöli a foglalást, hogy ugyanarra
a foglalásra ne menjen ki újabb emlékeztető.
Futtatható böngészőből (helyben: http://localhost/cron/emlekeztetok.php)
és parancssorból is (php cron/emlekeztetok.php). */

date_default_timezone_set('Europe/Budapest');

require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/email.php';

$EMLEKEZTETO_ORAK = 24;

$most  = date('Y-m-d H:i:s');
$hatar = date('Y-m-d H:i:s', strtotime("+{$EMLEKEZTETO_ORAK} hours"));

// Esedékes foglalások a vendég nevével és e-mail címével
$stmt = $pdo->prepare(
    'SELECT f.id, f.kezdo_ido, u.nev, u.email
     FROM foglalasok f
     JOIN users u ON f.user_id = u.id
     WHERE f.kezdo_ido BETWEEN :most AND :hatar
       AND f.emlekeztetett = 0'
);
$stmt->execute([':most' => $most, ':hatar' => $hatar]);
$foglalasok = $stmt->fetchAll();

if (!$foglalasok) {
    echo "Nincs küldendő emlékeztető.\n";
    exit;
}

$megjelol  = $pdo->prepare('UPDATE foglalasok SET emlekeztetett = 1 WHERE id = :id');
$elkuldott = 0;

foreach ($foglalasok as $f) {
    if (empty($f['email'])) {
        continue;
    }

    $datum = date('Y. m. d.', strtotime($f['kezdo_ido']));
    $ido   = date('H:i', strtotime($f['kezdo_ido']));

    $sikeres = email_kuldes($f['email'], 'Emlékeztető: Holnapi időpontod a Legends Fodrászatban', "
        <p style='font-size: 16px;'>Kedves <strong>{$f['nev']}</strong>!</p>
        <p>Emlékeztetünk, hogy holnap foglalásod van nálunk:</p>
        <div style='background: white; border-left: 4px solid #c9a84c; padding: 16px; margin: 16px 0; border-radius: 4px;'>
            <p style='margin: 4px 0;'><strong>Dátum:</strong> {$datum}</p>
            <p style='margin: 4px 0;'><strong>Időpont:</strong> {$ido}</p>
        </div>
        <p>Helyszín: <strong>Komárom, Klapka György út 7.</strong></p>
        <p style='color: #888; font-size: 13px; margin-top: 24px;'>Ha le szeretnéd mondani, kérjük vedd fel velünk a kapcsolatot telefonon: +36 70 411 3523</p>");

    // Csak sikeres küldés után jelöljük meg, így hiba esetén a következő futás újrapróbálja
    if ($sikeres) {
        $megjelol->execute([':id' => $f['id']]);
        $elkuldott++;
        echo "Emlékeztető elküldve: #{$f['id']} foglalás ({$datum} {$ido})\n";
    } else {
        echo "Hiba a küldéskor: #{$f['id']} foglalás\n";
    }
}

echo "Összesen elküldve: {$elkuldott} emlékeztető.\n";
