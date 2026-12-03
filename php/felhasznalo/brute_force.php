<?php
/* Védelem az ismételt jelszópróbálgatás ellen */

require_once __DIR__ . '/../db.php';

define('BF_MAX_PROBALKOZAS', 5);   // ennyi hiba után indul a kitiltás
define('BF_CLEANUP_ORAK', 24);     // ennyi óra után törlődnek a régi rekordok


// A látogató IP-címe.

function bf_get_ip(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipk = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ipk[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}


// A kitiltás hossza percben a hibás próbálkozások száma alapján

function bf_kitiltas_perc(int $hibas_szam): int
{
    if ($hibas_szam < BF_MAX_PROBALKOZAS) {
        return 0;
    }

    // Melyik csoportba esik a hibák száma
    $szint  = (int)floor(($hibas_szam - 1) / BF_MAX_PROBALKOZAS);
    $percek = [5, 15, 45, 120];
    $index  = min($szint - 1, count($percek) - 1);

    return $percek[max(0, $index)];
}


 // Ki van-e tiltva a látogató IP-címe?

function bf_ellenorzes(): array
{
    $pdo = db();
    $ip  = bf_get_ip();
    $nincs_kitiltas = ['kitiltva' => false, 'masodperc' => 0, 'probalkozas' => 0, 'perc' => 0];

    // 24 óránál régebbi rekordok törlése
    $pdo->prepare('DELETE FROM login_kiserlet WHERE idopont < DATE_SUB(NOW(), INTERVAL :orak HOUR)')
        ->execute([':orak' => BF_CLEANUP_ORAK]);

    // Hibás próbálkozások száma erről az IP-ről
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS szam FROM login_kiserlet
         WHERE ip = :ip AND idopont > DATE_SUB(NOW(), INTERVAL :orak HOUR)'
    );
    $stmt->execute([':ip' => $ip, ':orak' => BF_CLEANUP_ORAK]);
    $hibas_szam = (int)$stmt->fetch()['szam'];
    $nincs_kitiltas['probalkozas'] = $hibas_szam;

    $kitiltas_perc = bf_kitiltas_perc($hibas_szam);
    if ($kitiltas_perc === 0) {
        return $nincs_kitiltas;
    }

    // A kitiltás az utolsó hibás próbálkozástól számít
    $stmt = $pdo->prepare('SELECT idopont FROM login_kiserlet WHERE ip = :ip ORDER BY idopont DESC LIMIT 1');
    $stmt->execute([':ip' => $ip]);
    $utolso = $stmt->fetch();
    if (!$utolso) {
        return $nincs_kitiltas;
    }

    $kitiltas_vege = strtotime($utolso['idopont']) + $kitiltas_perc * 60;
    if (time() < $kitiltas_vege) {
        return [
            'kitiltva'    => true,
            'masodperc'   => $kitiltas_vege - time(),
            'probalkozas' => $hibas_szam,
            'perc'        => $kitiltas_perc,
        ];
    }

    return $nincs_kitiltas;
}


// Sikertelen bejelentkezési kísérlet rögzítése.

function bf_hibas_kiserlet(?string $email = null): void
{
    db()->prepare('INSERT INTO login_kiserlet (ip, email) VALUES (:ip, :email)')
        ->execute([':ip' => bf_get_ip(), ':email' => $email]);
}


// Sikeres bejelentkezés után az IP-cím korábbi kísérleteinek törlése.

function bf_sikeres_bejelentkezes(): void
{
    db()->prepare('DELETE FROM login_kiserlet WHERE ip = :ip')
        ->execute([':ip' => bf_get_ip()]);
}


//Hátralévő idő olvasható formában

function bf_ido_szoveg(int $masodperc): string
{
    if ($masodperc <= 0) {
        return '';
    }
    $perc = intdiv($masodperc, 60);
    $mp   = $masodperc % 60;

    if ($perc > 0 && $mp > 0) {
        return "{$perc} perc {$mp} másodperc";
    }
    return $perc > 0 ? "{$perc} perc" : "{$mp} másodperc";
}
