<?php
/* Az admin panel adatbázis-műveletei */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../email.php';

function getAppointmentsPDO(): array
{
    return db()->query(
        'SELECT f.id, f.kezdo_ido, f.befejezo_ido, f.vendegnev, f.user_id, f.megjegyzes,
                u.telefon, u.email AS user_email, u.nev AS user_nev
         FROM foglalasok f
         LEFT JOIN users u ON f.user_id = u.id
         WHERE DATE(f.kezdo_ido) >= CURDATE()
         ORDER BY f.kezdo_ido ASC'
    )->fetchAll();
}


 // A regisztrált felhasználók, a legújabbal kezdve.

function getRegisteredUsers(): array
{
    return db()->query(
        'SELECT id, nev, email, is_approved, is_admin, letrehozva, utolso_belepes
         FROM users ORDER BY letrehozva DESC'
    )->fetchAll();
}


  // Foglalás törlése, majd értesítő e-mail a vendégnek.

function deleteAppointmentPDO(int $foglalas_id): bool
{
    $pdo = db();

    // A foglalás és a vendég adatai még a törlés előtt kellenek az e-mailhez
    $stmt = $pdo->prepare(
        'SELECT f.kezdo_ido, f.vendegnev, u.email AS user_email, u.nev AS user_nev
         FROM foglalasok f
         LEFT JOIN users u ON f.user_id = u.id
         WHERE f.id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $foglalas_id]);
    $foglalas = $stmt->fetch();

    $stmt = $pdo->prepare('DELETE FROM foglalasok WHERE id = :id');
    $stmt->execute([':id' => $foglalas_id]);
    $torolve = $stmt->rowCount() > 0;

    // Értesítés csak regisztrált felhasználó foglalásánál
    if ($torolve && $foglalas && !empty($foglalas['user_email'])) {
        $datum = date('Y. m. d.', strtotime($foglalas['kezdo_ido']));
        $ido   = date('H:i', strtotime($foglalas['kezdo_ido']));
        $nev   = $foglalas['user_nev'] ?? $foglalas['vendegnev'];

        email_kuldes($foglalas['user_email'], 'Foglalás törölve – Legends Fodrászat', "
            <p style='font-size: 16px;'>Kedves <strong>{$nev}</strong>!</p>
            <p>Sajnálattal értesítünk, hogy az alábbi foglalásod törölve lett:</p>
            <div style='background: white; border-left: 4px solid #e74c3c; padding: 16px; margin: 16px 0; border-radius: 4px;'>
                <p style='margin: 4px 0;'><strong>Dátum:</strong> {$datum}</p>
                <p style='margin: 4px 0;'><strong>Időpont:</strong> {$ido}</p>
            </div>
            <p>Ha szeretnél új időpontot foglalni, kérjük látogass el weboldalunkra vagy hívj minket.</p>
            <p style='color: #888; font-size: 13px; margin-top: 20px;'>Telefonszám: +36 70 411 3523<br>Weboldal: legendsfodraszat.hu</p>");
    }

    return $torolve;
}
